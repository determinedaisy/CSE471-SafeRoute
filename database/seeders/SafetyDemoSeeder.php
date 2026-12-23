<?php

namespace Database\Seeders;

use App\Models\SafetyCategory;
use App\Models\SafetyReport;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Schema;

/**
 * Demo community reports so the Safety Heatmap and the AI Area Risk Summary have data.
 *
 * Run with:  php artisan db:seed --class=SafetyDemoSeeder
 * Safe to run more than once (it will not create duplicates).
 */
class SafetyDemoSeeder extends Seeder
{
    public function run(): void
    {
        if (! Schema::hasColumn('safety_reports', 'incident_date')) {
            $this->command?->error('safety_reports is missing the incident columns. Run: php artisan migrate');

            return;
        }

        // Seeded user, or the first user in the database.
        $user = User::where('email', 'test@example.com')->first() ?? User::first();

        if (! $user) {
            $this->command?->error('No users found. Register an account first, or run: php artisan db:seed');

            return;
        }

        $categoryNames = [
            'Harassment', 'Theft', 'Unsafe Area', 'Poor Lighting',
            'Suspicious Activity', 'Road Safety', 'Other',
        ];

        $categories = [];
        foreach ($categoryNames as $name) {
            $categories[$name] = SafetyCategory::firstOrCreate(['name' => $name]);
        }

        // [category, description, address, lat, lng, days ago, time, severity, status]
        $reports = [
            // Dhanmondi
            ['Poor Lighting', 'Streetlights out along the lake side path.', 'Dhanmondi Lake Road, Dhanmondi, Dhaka', 23.7461, 90.3742, 3, '22:15', 2, 'verified'],
            ['Harassment', 'Verbal harassment near the bus stop after dark.', 'Satmasjid Road, Dhanmondi, Dhaka', 23.7465, 90.3760, 5, '21:40', 5, 'verified'],
            ['Theft', 'Phone snatched from a rickshaw passenger.', 'Road 27, Dhanmondi, Dhaka', 23.7508, 90.3721, 8, '20:30', 4, 'verified'],
            ['Suspicious Activity', 'Group loitering near the closed shops.', 'Road 5, Dhanmondi, Dhaka', 23.7433, 90.3769, 12, '23:05', 3, 'verified'],
            ['Poor Lighting', 'Very dark underpass near Science Lab.', 'Science Lab, Dhanmondi, Dhaka', 23.7392, 90.3812, 2, '19:50', 2, 'pending'],

            // Mirpur
            ['Theft', 'Bag snatching reported near the Mirpur 10 flyover.', 'Mirpur 10, Dhaka', 23.8069, 90.3687, 4, '20:10', 4, 'verified'],
            ['Unsafe Area', 'Isolated stretch with no shops after 9 PM.', 'Mirpur 11, Dhaka', 23.8186, 90.3659, 9, '21:20', 3, 'verified'],
            ['Road Safety', 'Open manhole near the market entrance.', 'Mirpur 12, Dhaka', 23.8275, 90.3662, 6, '10:30', 3, 'verified'],

            // Gulshan
            ['Road Safety', 'Broken footpath tiles, hard to walk at night.', 'Gulshan 2, Dhaka', 23.7925, 90.4078, 7, '18:45', 3, 'verified'],
            ['Poor Lighting', 'Dim lighting on the service road.', 'Gulshan 1, Dhaka', 23.7806, 90.4167, 10, '22:00', 2, 'verified'],

            // Uttara
            ['Harassment', 'Catcalling near the Sector 7 park.', 'Sector 7, Uttara, Dhaka', 23.8759, 90.3795, 2, '21:55', 5, 'verified'],
            ['Suspicious Activity', 'Motorbike following pedestrians.', 'Sector 10, Uttara, Dhaka', 23.8700, 90.3990, 11, '23:30', 3, 'verified'],
            ['Unsafe Area', 'Empty road near the lakeside after midnight.', 'Sector 4, Uttara, Dhaka', 23.8650, 90.4010, 14, '00:30', 3, 'verified'],

            // Badda
            ['Theft', 'Pickpocketing at the crowded bus stop.', 'Merul Badda, Dhaka', 23.7726, 90.4253, 5, '17:30', 4, 'verified'],
            ['Harassment', 'Harassment reported near the overpass.', 'Badda, Dhaka', 23.7810, 90.4260, 13, '21:10', 5, 'verified'],
            ['Poor Lighting', 'Broken lights near the Link Road underpass.', 'Link Road, Badda, Dhaka', 23.7800, 90.4190, 6, '20:40', 2, 'pending'],
        ];

        $created = 0;

        foreach ($reports as [$category, $description, $address, $lat, $lng, $daysAgo, $time, $severity, $status]) {
            $report = SafetyReport::updateOrCreate(
                ['description' => $description, 'address' => $address],
                [
                    'user_id' => $user->id,
                    'category_id' => $categories[$category]->id,
                    'latitude' => $lat,
                    'longitude' => $lng,
                    'incident_date' => now('Asia/Dhaka')->subDays($daysAgo)->format('Y-m-d'),
                    'incident_time' => $time,
                    'severity' => $severity,
                    'status' => $status,
                ]
            );

            if ($report->wasRecentlyCreated) {
                $created++;
            }
        }

        $this->command?->info("Safety demo data ready ({$created} new reports, " . count($reports) . ' total).');
    }
}
