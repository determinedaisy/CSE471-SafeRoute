<?php

namespace App\Console\Commands;

use App\Models\Trip;
use App\Models\SosAlert;
use App\Models\Notification;
use App\Models\TrustedContact;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;

#[\Illuminate\Console\Attributes\Signature('app:detect-missed-checkins')]
#[\Illuminate\Console\Attributes\Description('Detect overdue trips and record missed check-in alerts')]
class DetectMissedCheckins extends Command
{
    public function handle(): int
    {
        $overdueTrips = Trip::where('status', 'active')
            ->whereNotNull('expected_arrival')
            ->where('expected_arrival', '<=', now())
            ->get();

        $createdCount = 0;

        foreach ($overdueTrips as $trip) {
            DB::transaction(function () use ($trip, &$createdCount) {

                $lockedTrip = Trip::whereKey($trip->id)
                    ->lockForUpdate()
                    ->first();

                if (!$lockedTrip || $lockedTrip->status !== 'active') {
                    return;
                }

                $alreadyRecorded = SosAlert::where('trip_id', $lockedTrip->id)
                    ->where('alert_type', 'missed_checkin')
                    ->exists();

                if ($alreadyRecorded) {
                    return;
                }

                $alert = SosAlert::create([
                    'user_id' => $lockedTrip->user_id,
                    'trip_id' => $lockedTrip->id,
                    'alert_type' => 'missed_checkin',
                    'latitude' => $lockedTrip->destination_latitude,
                    'longitude' => $lockedTrip->destination_longitude,
                    'message' => 'The expected trip arrival time has passed without completion.',
                    'status' => 'active',
                    'triggered_at' => now(),
                ]);

                $contacts = TrustedContact::where('user_id', $lockedTrip->user_id)
                    ->where('is_selected_for_sos', true)
                    ->whereNotNull('phone_verified_at')
                    ->orderBy('priority_order')
                    ->get();

                foreach ($contacts as $contact) {
                    Notification::create([
                        'user_id' => $lockedTrip->user_id,
                        'trip_id' => $lockedTrip->id,
                        'sos_alert_id' => $alert->id,
                        'trusted_contact_id' => $contact->id,
                        'type' => 'sms',
                        'recipient' => $contact->phone,
                        'message' => 'Missed check-in alert: A trip has passed its expected arrival time.',
                        'status' => 'pending',
                    ]);
                }

                $createdCount++;
            });
        }

        $this->info("Missed check-in alerts created: {$createdCount}");

        return self::SUCCESS;
    }
}
