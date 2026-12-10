<?php

namespace Database\Seeders;

use App\Models\SafePlace;
use App\Models\User;
use Illuminate\Database\Seeder;

class SafePlaceSeeder extends Seeder
{
    /**
     * Seed sample safe places for the Safe Places Directory.
     */
    public function run(): void
    {
        $admin = User::where('role', 'admin')->first();

        $places = [
            [
                'approved_by' => $admin?->id,
                'name' => 'Lazz Pharma Dhanmondi',
                'category' => 'pharmacy',
                'description' => 'Open 24/7. Well-lit main road entrance with security staff.',
                'address' => 'Satmasjid Road, Dhanmondi, Dhaka',
                'latitude' => 23.7465,
                'longitude' => 90.3760,
                'phone' => '01711000001',
                'status' => 'approved',
            ],
            [
                'approved_by' => $admin?->id,
                'name' => 'Dhanmondi Police Station',
                'category' => 'police_station',
                'description' => '24-hour emergency help desk and patrol dispatch.',
                'address' => 'Road 6, Dhanmondi, Dhaka',
                'latitude' => 23.7412,
                'longitude' => 90.3795,
                'phone' => '01320039520',
                'status' => 'approved',
            ],
            [
                'approved_by' => $admin?->id,
                'name' => 'Square Hospital Emergency',
                'category' => 'hospital',
                'description' => '24/7 emergency medical care and well-lit ambulance bay.',
                'address' => '18/F Bir Uttam Qazi Nuruzzaman Sarak, Panthapath, Dhaka',
                'latitude' => 23.7529,
                'longitude' => 90.3815,
                'phone' => '10616',
                'status' => 'approved',
            ],
            [
                'approved_by' => $admin?->id,
                'name' => 'BRAC University Security Gate',
                'category' => 'women_help_desk',
                'description' => '24-hour campus security and safe waiting area.',
                'address' => 'Kha 224 Bir Uttam Rafiqul Islam Ave, Merul Badda, Dhaka',
                'latitude' => 23.7726,
                'longitude' => 90.4253,
                'phone' => '09638464646',
                'status' => 'approved',
            ],
            [
                'approved_by' => null,
                'name' => 'Popular Diagnostic 24h Pharmacy',
                'category' => 'pharmacy',
                'description' => 'Open late night near Science Lab intersection.',
                'address' => 'Road 2, Dhanmondi, Dhaka',
                'latitude' => 23.7392,
                'longitude' => 90.3812,
                'phone' => '01711000002',
                'status' => 'pending',
            ],
        ];

        foreach ($places as $place) {
            SafePlace::firstOrCreate(['name' => $place['name']], $place);
        }
    }
}
