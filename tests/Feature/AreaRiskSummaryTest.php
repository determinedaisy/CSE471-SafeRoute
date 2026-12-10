<?php

namespace Tests\Feature;

use App\Models\SafetyCategory;
use App\Models\SafetyReport;
use App\Models\User;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Schema;
use Tests\TestCase;

class AreaRiskSummaryTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();

        Schema::dropAllTables();

        Schema::create('users', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('email')->unique();
            $table->string('phone')->nullable();
            $table->string('role')->default('user');
            $table->timestamp('email_verified_at')->nullable();
            $table->string('password');
            $table->rememberToken();
            $table->timestamps();
        });

        foreach ([
            '2026_12_03_203309_create_safety_categories_table.php',
            '2026_12_03_203410_create_safety_reports_table.php',
            '2026_12_07_120000_add_incident_details_to_safety_reports_table.php',
        ] as $migration) {
            (require database_path("migrations/{$migration}"))->up();
        }
    }

    public function test_summarize_requires_area_or_coordinates(): void
    {
        $this->postJson('/api/risk-summary', [])
            ->assertUnprocessable()
            ->assertJsonValidationErrors(['area']);
    }

    public function test_summarize_returns_no_reports_when_only_pending_or_unmatched_reports_exist(): void
    {
        $user = User::factory()->create();
        $category = SafetyCategory::create(['name' => 'Poor Lighting']);

        SafetyReport::create([
            'user_id' => $user->id,
            'category_id' => $category->id,
            'description' => 'Dark alley',
            'address' => 'Dhanmondi 15, Dhaka',
            'latitude' => 23.7450,
            'longitude' => 90.3770,
            'status' => 'pending',
        ]);

        $this->postJson('/api/risk-summary', ['area' => 'Dhanmondi'])
            ->assertOk()
            ->assertJsonPath('total_reports', 0)
            ->assertJsonPath('source', 'no_reports')
            ->assertJsonPath('disclaimer', 'Based on community reports, not official crime data.');
    }

    public function test_summarize_uses_gemini_when_configured_and_returns_breakdowns(): void
    {
        config(['safety.gemini_key' => 'test-gemini-key', 'safety.gemini_model' => 'gemini-2.0-flash']);

        Http::fake([
            'https://generativelanguage.googleapis.com/*' => Http::response([
                'candidates' => [
                    [
                        'content' => [
                            'parts' => [
                                ['text' => 'Dhanmondi has 2 verified reports, mostly during late night. Stick to main roads.'],
                            ],
                        ],
                    ],
                ],
            ], 200),
        ]);

        $user = User::factory()->create();
        $lighting = SafetyCategory::create(['name' => 'Poor Lighting']);
        $harassment = SafetyCategory::create(['name' => 'Harassment']);

        SafetyReport::create([
            'user_id' => $user->id,
            'category_id' => $lighting->id,
            'description' => 'Streetlights out',
            'address' => 'Dhanmondi 15, Dhaka',
            'latitude' => 23.7450,
            'longitude' => 90.3770,
            'incident_date' => '2026-12-08',
            'incident_time' => '22:30',
            'status' => 'verified',
        ]);

        SafetyReport::create([
            'user_id' => $user->id,
            'category_id' => $harassment->id,
            'description' => 'Verbal harassment near bus stop',
            'address' => 'Satmasjid Road, Dhanmondi',
            'latitude' => 23.7460,
            'longitude' => 90.3755,
            'incident_date' => '2026-12-08',
            'incident_time' => '19:15',
            'status' => 'verified',
        ]);

        $this->postJson('/api/risk-summary', ['area' => 'Dhanmondi'])
            ->assertOk()
            ->assertJsonPath('area', 'Dhanmondi')
            ->assertJsonPath('total_reports', 2)
            ->assertJsonPath('source', 'gemini_ai')
            ->assertJsonPath('breakdown.by_category.Poor Lighting', 1)
            ->assertJsonPath('breakdown.by_category.Harassment', 1)
            ->assertJsonPath('breakdown.by_time_of_day.evening (18:00-20:59)', 1)
            ->assertJsonPath('breakdown.by_time_of_day.late_night (21:00-05:59)', 1);
    }

    public function test_summarize_falls_back_gracefully_when_gemini_fails(): void
    {
        config(['safety.gemini_key' => 'test-gemini-key']);

        Http::fake([
            'https://generativelanguage.googleapis.com/*' => Http::response([], 500),
        ]);

        $user = User::factory()->create();
        $theft = SafetyCategory::create(['name' => 'Theft']);

        SafetyReport::create([
            'user_id' => $user->id,
            'category_id' => $theft->id,
            'description' => 'Bag snatching reported',
            'address' => 'Mirpur 10, Dhaka',
            'latitude' => 23.8069,
            'longitude' => 90.3687,
            'incident_date' => '2026-12-08',
            'incident_time' => '20:00',
            'status' => 'verified',
        ]);

        $this->postJson('/api/risk-summary', [
            'latitude' => 23.8070,
            'longitude' => 90.3688,
            'radius_km' => 1.5,
        ])
            ->assertOk()
            ->assertJsonPath('total_reports', 1)
            ->assertJsonPath('source', 'community_stats_fallback')
            ->assertJsonPath('breakdown.by_category.Theft', 1);
    }

    public function test_stats_endpoint_returns_aggregated_breakdown(): void
    {
        $user = User::factory()->create();
        $category = SafetyCategory::create(['name' => 'Road Safety']);

        SafetyReport::create([
            'user_id' => $user->id,
            'category_id' => $category->id,
            'description' => 'Broken manhole cover',
            'address' => 'Gulshan 2, Dhaka',
            'latitude' => 23.7925,
            'longitude' => 90.4078,
            'incident_date' => '2026-12-08',
            'incident_time' => '10:00',
            'status' => 'verified',
        ]);

        $this->getJson('/api/risk-summary/stats?area=Gulshan')
            ->assertOk()
            ->assertJsonPath('area', 'Gulshan')
            ->assertJsonPath('total_reports', 1)
            ->assertJsonPath('breakdown.by_category.Road Safety', 1);
    }

    public function test_authenticated_web_user_can_view_risk_summary_page(): void
    {
        $this->withoutVite();
        $user = User::factory()->create(['role' => 'user']);

        $this->actingAs($user)
            ->get('/risk-summary')
            ->assertOk()
            ->assertSee('AI Area Risk Summary');
    }
}
