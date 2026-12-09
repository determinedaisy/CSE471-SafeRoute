<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\SosAlert;
use App\Models\Notification;
use App\Models\TrustedContact;
use Illuminate\Database\Seeder;

class AlertLogSeeder extends Seeder
{
    public function run(): void
    {
        // Use the existing test account created by DatabaseSeeder.
        $user = User::where('email', 'test@example.com')->first();

        if (!$user) {
            $this->command?->warn(
                'Test user not found. Run php artisan db:seed first.'
            );

            return;
        }

        // Create demo trusted contacts without duplicating them.
        $contacts = [
            [
                'name' => 'Demo Trusted Contact 1',
                'phone' => '+8801700000001',
                'relationship' => 'Family',
                'priority_order' => 1,
            ],
            [
                'name' => 'Demo Trusted Contact 2',
                'phone' => '+8801700000002',
                'relationship' => 'Friend',
                'priority_order' => 2,
            ],
        ];

        $trustedContacts = [];

        foreach ($contacts as $contactData) {
            $contact = TrustedContact::firstOrCreate(
                [
                    'user_id' => $user->id,
                    'phone' => $contactData['phone'],
                ],
                [
                    'name' => $contactData['name'],
                    'relationship' => $contactData['relationship'],
                    'priority_order' => $contactData['priority_order'],
                    'is_selected_for_sos' => true,
                    'phone_verified_at' => now(),
                ]
            );

            $trustedContacts[] = $contact;
        }

        // Demo SOS alert.
        $sosAlert = SosAlert::firstOrCreate(
            [
                'user_id' => $user->id,
                'alert_type' => 'sos',
                'message' => 'DEMO: Sample SOS alert for testing the Alert Log.',
            ],
            [
                'trip_id' => null,
                'latitude' => 23.8103,
                'longitude' => 90.4125,
                'status' => 'resolved',
                'triggered_at' => now()->subDays(2),
                'resolved_at' => now()->subDays(2)->addMinutes(10),
            ]
        );

        // Demo missed-check-in alert.
        $missedCheckin = SosAlert::firstOrCreate(
            [
                'user_id' => $user->id,
                'alert_type' => 'missed_checkin',
                'message' => 'DEMO: Sample missed check-in alert for testing.',
            ],
            [
                'trip_id' => null,
                'latitude' => 23.7806,
                'longitude' => 90.4070,
                'status' => 'active',
                'triggered_at' => now()->subDay(),
                'resolved_at' => null,
            ]
        );

        // Create pending notification records for each demo alert.
        // These records do NOT mean messages were actually sent.
        foreach ([$sosAlert, $missedCheckin] as $alert) {
            foreach ($trustedContacts as $contact) {
                Notification::firstOrCreate(
                    [
                        'sos_alert_id' => $alert->id,
                        'trusted_contact_id' => $contact->id,
                        'recipient' => $contact->phone,
                    ],
                    [
                        'user_id' => $user->id,
                        'trip_id' => null,
                        'type' => 'demo',
                        'message' => 'DEMO: Notification record for Alert #' . $alert->id,
                        'status' => 'pending',
                        'sent_at' => null,
                        'acknowledged_at' => null,
                    ]
                );
            }
        }

        $this->command?->info(
            'Alert Log demo data seeded successfully.'
        );
    }
}
