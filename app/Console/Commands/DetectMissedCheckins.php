<?php

namespace App\Console\Commands;

use App\Models\Trip;
use App\Models\Notification;
use App\Models\SosAlert;
use App\Models\TrustedContact;
use App\Services\TelegramService;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;

class DetectMissedCheckins extends Command
{
    protected $signature = 'app:detect-missed-checkins {--backfill : Restore notification history from recorded trip deliveries without sending messages}';
    protected $description = 'Remind overdue commuters and send missed check-in Telegram alerts after the grace period';

    public function handle(TelegramService $telegram): int
    {
        // This mode only repairs history. It never calls the Telegram API.
        if ($this->option('backfill')) {
            return $this->backfillNotifications();
        }

        Trip::query()
            ->where('status', 'active')
            ->whereNull('ended_at')
            ->whereNotNull('checkin_grace_seconds')
            ->whereNull('checkin_alerted_at')
            ->whereNotNull('expected_arrival')
            ->where('expected_arrival', '<=', now())
            ->chunkById(100, function ($trips) use ($telegram) {
                foreach ($trips as $trip) {
                    try {
                        $event = $this->advanceCheckin($trip->id);
                        if ($event !== null) {
                            $this->deliver($event, $telegram);
                        }
                    } catch (\Throwable $e) {
                        // Do not stop checking other trips if one fails.
                        $this->error("Check-in processing failed for trip #{$trip->id}.");
                        report($e);
                    }
                }
            });

        return self::SUCCESS;
    }

    private function advanceCheckin(int $id): ?array
    {
        return DB::transaction(function () use ($id) {
            $trip = Trip::whereKey($id)->lockForUpdate()->first();

            if (!$trip || $trip->status !== 'active' || $trip->ended_at
                || !$trip->checkin_grace_seconds || $trip->checkin_alerted_at
                || !$trip->expected_arrival || $trip->expected_arrival->isFuture()) {
                return null;
            }

            // First scheduled check after the deadline records the reminder.
            // Give the full grace period, even if the scheduler was delayed.
            if (!$trip->checkin_reminded_at) {
                $trip->forceFill(['checkin_reminded_at' => now()])->save();
                $this->info("Arrival reminder recorded for trip #{$id}.");
                return null;
            }

            if ($trip->checkin_reminded_at->copy()
                ->addSeconds($trip->checkin_grace_seconds)->isFuture()) {
                return null;
            }

            // Also guard against alerts created by the previous command.
            if (SosAlert::where('trip_id', $id)->where('alert_type', 'missed_checkin')->exists()) {
                $trip->forceFill(['checkin_alerted_at' => now()])->save();
                return null;
            }

            // Never pretend the destination is the commuter's actual location.
            $hasLocation = $trip->last_latitude !== null
                && $trip->last_longitude !== null && $trip->last_location_at !== null;
            $latitude = $hasLocation ? $trip->last_latitude : null;
            $longitude = $hasLocation ? $trip->last_longitude : null;

            $alert = SosAlert::create([
                'user_id' => $trip->user_id,
                'trip_id' => $id,
                'alert_type' => 'missed_checkin',
                'latitude' => $latitude,
                'longitude' => $longitude,
                'message' => 'Expected arrival and grace period passed without safe arrival confirmation.',
                'status' => 'active',
                'triggered_at' => now(),
            ]);

            // Persist one alert and its delivery plan before any external calls.
            // A second scheduler process cannot claim the same trip.
            $ids = $trip->checkin_contact_ids ?? [];
            $delivery = [];
            foreach ($ids as $contactId) {
                $delivery[] = ['contact_id' => (int) $contactId, 'status' => 'pending'];
            }

            $trip->forceFill([
                'checkin_alerted_at' => now(),
                'checkin_delivery' => $delivery,
            ])->save();

            return [
                'trip_id' => $id,
                'alert_id' => $alert->id,
                'user_id' => $trip->user_id,
                'commuter' => $trip->user?->name ?? 'Your trusted commuter',
                'destination' => $trip->destination,
                'latitude' => $latitude,
                'longitude' => $longitude,
                'location_at' => $hasLocation ? $trip->last_location_at->toIso8601String() : null,
                'contact_ids' => $ids,
            ];
        });
    }

    private function deliver(array $event, TelegramService $telegram): void
    {
        foreach ($event['contact_ids'] as $contactId) {
            // Re-check ownership, verification and Telegram connection at send time.
            $contact = TrustedContact::where('user_id', $event['user_id'])
                ->whereKey($contactId)
                ->whereNotNull('phone_verified_at')
                ->whereNotNull('telegram_chat_id')->first();

            $notificationId = null;
            $stillActive = Trip::whereKey($event['trip_id'])
                ->where('status', 'active')->whereNull('ended_at')->exists();

            if (!$stillActive) {
                $status = 'cancelled';
            } elseif (!$contact) {
                $status = 'skipped';
            } else {
                $message = "⚠️ SAFEROUTE MISSED CHECK-IN\n\n"
                    . "Hi {$contact->name}, {$event['commuter']} has not confirmed safe arrival "
                    . "before the expected arrival time and grace period ended.\n"
                    . "Destination: {$event['destination']}\n\n"
                    . "Please contact them to check that they are safe.";

                if ($event['latitude'] !== null && $event['longitude'] !== null) {
                    $message .= "\n\nLast reported location ({$event['location_at']}):\n"
                        . "https://www.openstreetmap.org/?mlat={$event['latitude']}&mlon={$event['longitude']}#map=16/{$event['latitude']}/{$event['longitude']}";
                } else {
                    $message .= "\n\nNo GPS location was available.";
                }

                // Create the real Telegram notification before sending it.
                // The alert history uses this table, not trips.checkin_delivery.
                $notification = DB::transaction(function () use ($event, $contact, $message) {
                    $trip = Trip::whereKey($event['trip_id'])->lockForUpdate()->first();
                    if (!$trip || $trip->status !== 'active' || $trip->ended_at) {
                        return null;
                    }

                    return Notification::firstOrCreate([
                        'sos_alert_id' => $event['alert_id'],
                        'trusted_contact_id' => $contact->id,
                        'type' => 'telegram',
                    ], [
                        'user_id' => $event['user_id'],
                        'trip_id' => $event['trip_id'],
                        'recipient' => (string) $contact->telegram_chat_id,
                        'message' => $message,
                        'status' => 'pending',
                    ]);
                });

                if ($notification === null) {
                    $status = 'cancelled';
                } elseif (!$notification->wasRecentlyCreated) {
                    // Never send a second message for an existing notification.
                    $status = match ($notification->status) {
                        'sent' => 'accepted',
                        'failed' => 'failed',
                        default => 'pending',
                    };
                } else {
                    $notificationId = $notification->id;
                    try {
                        $status = $telegram->sendSos(
                                                     $contact->telegram_chat_id,
                                                              $message,
                                                               $notificationId
                                                    ) !== null ? 'accepted' : 'failed';
                    } catch (\Throwable $e) {
                        $status = 'failed';
                    }
                }
            }

            DB::transaction(function () use ($event, $contactId, $contact, $status, $notificationId) {
                $trip = Trip::whereKey($event['trip_id'])->lockForUpdate()->first();
                if ($notificationId !== null) {
                    Notification::whereKey($notificationId)->update([
                        'status' => $status === 'accepted' ? 'sent' : 'failed',
                        'sent_at' => $status === 'accepted' ? now() : null,
                    ]);
                }
                if (!$trip) {
                    return;
                }
                $delivery = $trip->checkin_delivery ?? [];
                foreach ($delivery as &$entry) {
                    if ((int) $entry['contact_id'] === (int) $contactId) {
                        $entry['status'] = $status;
                        $entry['name'] = $contact?->name ?? 'Unavailable contact';
                    }
                }
                unset($entry);
                $trip->forceFill(['checkin_delivery' => $delivery])->save();
            });
        }
        $this->info("Missed check-in alert #{$event['alert_id']} recorded for trip #{$event['trip_id']}.");
    }

    /**
     * Repair older missed-check-in alerts that have recorded Telegram outcomes
     * on the trip but no corresponding notification history.
     *
     * Never sends messages, guesses timestamps, or touches manual SOS records.
     */
    private function backfillNotifications(): int
    {
        $created = 0;
        $skipped = 0;

        Trip::query()
            ->whereNotNull('checkin_alerted_at')
            ->whereNotNull('checkin_delivery')
            ->chunkById(100, function ($trips) use (&$created, &$skipped) {
                foreach ($trips as $candidate) {
                    DB::transaction(function () use ($candidate, &$created, &$skipped) {
                        $trip = Trip::whereKey($candidate->id)->lockForUpdate()->first();
                        if (!$trip || !$trip->user_id) {
                            return;
                        }

                        $alerts = SosAlert::where('trip_id', $trip->id)
                            ->where('user_id', $trip->user_id)
                            ->where('alert_type', 'missed_checkin')
                            ->get();

                        // Avoid guessing which alert a delivery belonged to.
                        if ($alerts->count() !== 1) {
                            $skipped++;
                            return;
                        }

                        $alert = $alerts->first();

                        foreach ($trip->checkin_delivery ?? [] as $entry) {
                            $result = $entry['status'] ?? null;
                            $contactId = $entry['contact_id'] ?? null;

                            // Only reconstruct known delivery attempts.
                            if (!$contactId || !in_array($result, ['accepted', 'failed'], true)) {
                                $skipped++;
                                continue;
                            }

                            $contact = TrustedContact::whereKey($contactId)
                                ->where('user_id', $trip->user_id)
                                ->first();

                            if (!$contact) {
                                $skipped++;
                                continue;
                            }

                            // Historical chat ID, exact message and delivery time
                            // were not saved. Do not invent any of them.
                            $message = 'Historical missed check-in Telegram delivery. '
                                . 'Original delivery result: ' . $result . '. '
                                . $alert->message;

                            if ($alert->latitude !== null && $alert->longitude !== null) {
                                $message .= "\nLast recorded alert location: "
                                    . "https://www.openstreetmap.org/?mlat={$alert->latitude}&mlon={$alert->longitude}#map=16/{$alert->latitude}/{$alert->longitude}";
                            }

                            $notification = Notification::firstOrCreate([
                                'sos_alert_id' => $alert->id,
                                'trusted_contact_id' => $contact->id,
                                'type' => 'telegram',
                            ], [
                                'user_id' => $trip->user_id,
                                'trip_id' => $trip->id,
                                'recipient' => (string) ($entry['name'] ?? $contact->name),
                                'message' => $message,
                                'status' => $result === 'accepted' ? 'sent' : 'failed',
                                'sent_at' => null,
                            ]);

                            if ($notification->wasRecentlyCreated) {
                                $created++;
                            }
                        }
                    });
                }
            });

        $this->info("Historical Telegram notification records created: {$created}");
        $this->info("Entries or trips skipped because delivery could not be reconstructed: {$skipped}");
        $this->info('No Telegram messages were sent.');

        return self::SUCCESS;
    }

}