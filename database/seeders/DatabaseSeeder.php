<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Create a test user
        User::firstOrCreate(
            ['email' => 'test@example.com'],
            [
                'name' => 'Test User',
                'password' => bcrypt('Password123'),
                'phone' => '01' . rand(3, 9) . rand(10000000, 99999999),

            ]
        );

        // Insert default safety categories
        $categories = [
            'Harassment',
            'Theft',
            'Unsafe Area',
            'Poor Lighting',
            'Suspicious Activity',
            'Road Safety',
            'Other',
        ];

        foreach ($categories as $category) {
            DB::table('safety_categories')->updateOrInsert(
                ['name' => $category],
                ['updated_at' => now(), 'created_at' => now()]
            );
        }
        // Seed sample Alert Log records.
// Seed sample Alert Log records.
$this->call(AlertLogSeeder::class);

// Seed sample Safe Places.
$this->call(SafePlaceSeeder::class);
    }
}
