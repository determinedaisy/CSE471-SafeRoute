<?php

namespace Tests\Feature;

use App\Models\SafePlace;
use App\Models\User;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Laravel\Sanctum\Sanctum;
use Tests\TestCase;

class SafePlaceTest extends TestCase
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
            '2026_12_03_203519_create_safe_places_table.php',
            '2026_12_12_180000_add_suggestion_details_to_safe_places_table.php',
        ] as $migration) {
            (require database_path("migrations/{$migration}"))->up();
        }
    }

    /**
     * A valid suggestion payload; override single keys per test.
     */
    private function suggestionPayload(array $overrides = []): array
    {
        return array_merge([
            'name' => 'Uttara 24h Pharmacy',
            'category' => 'pharmacy',
            'address' => 'Sector 7, Uttara, Dhaka',
            'latitude' => 23.8759,
            'longitude' => 90.3795,
            'phone' => '01711000099',
            'opening_hours' => 'Open 24 hours',
            'reason' => 'Open all night, well lit, and a guard stands at the door.',
        ], $overrides);
    }

    public function test_public_index_returns_only_approved_safe_places_and_supports_filters(): void
    {
        SafePlace::create([
            'name' => 'Lazz Pharma Dhanmondi',
            'category' => 'pharmacy',
            'address' => 'Satmasjid Road, Dhanmondi',
            'latitude' => 23.7465,
            'longitude' => 90.3760,
            'status' => 'approved',
        ]);

        SafePlace::create([
            'name' => 'Dhanmondi Police Station',
            'category' => 'police_station',
            'address' => 'Road 6, Dhanmondi',
            'latitude' => 23.7412,
            'longitude' => 90.3795,
            'status' => 'approved',
        ]);

        SafePlace::create([
            'name' => 'Unverified Shelter',
            'category' => 'shelter',
            'address' => 'Dhanmondi',
            'latitude' => 23.7400,
            'longitude' => 90.3700,
            'status' => 'pending',
        ]);

        $this->getJson('/api/safe-places')
            ->assertOk()
            ->assertJsonPath('count', 2);

        $this->getJson('/api/safe-places?category=pharmacy&area=Satmasjid')
            ->assertOk()
            ->assertJsonPath('count', 1)
            ->assertJsonPath('data.0.name', 'Lazz Pharma Dhanmondi');
    }

    public function test_index_sorts_nearest_first_and_includes_distance_when_coordinates_are_given(): void
    {
        // Names are chosen so alphabetical order is the OPPOSITE of distance order.
        SafePlace::create([
            'name' => 'Alpha Far Place',
            'category' => 'hospital',
            'address' => 'Badda, Dhaka',
            'latitude' => 23.7726,
            'longitude' => 90.4253,
            'status' => 'approved',
        ]);
        SafePlace::create([
            'name' => 'Middle Place',
            'category' => 'police_station',
            'address' => 'Road 6, Dhanmondi',
            'latitude' => 23.7529,
            'longitude' => 90.3815,
            'status' => 'approved',
        ]);
        SafePlace::create([
            'name' => 'Zulu Near Place',
            'category' => 'pharmacy',
            'address' => 'Satmasjid Road, Dhanmondi',
            'latitude' => 23.7466,
            'longitude' => 90.3761,
            'status' => 'approved',
        ]);

        $response = $this->getJson('/api/safe-places?latitude=23.7465&longitude=90.3760')
            ->assertOk()
            ->assertJsonPath('count', 3);

        $names = collect($response->json('data'))->pluck('name')->all();
        $this->assertSame(['Zulu Near Place', 'Middle Place', 'Alpha Far Place'], $names);

        $distances = collect($response->json('data'))->pluck('distance_km')->all();
        $this->assertNotContains(null, $distances);
        $sorted = $distances;
        sort($sorted);
        $this->assertSame($sorted, $distances, 'distance_km must be ascending');
        $this->assertLessThan(0.1, $distances[0]);   // a few metres away
        $this->assertGreaterThan(4, $distances[2]);  // several km away

        // Without coordinates: alphabetical, and no distance is calculated.
        $plain = $this->getJson('/api/safe-places')->assertOk();
        $this->assertSame(
            ['Alpha Far Place', 'Middle Place', 'Zulu Near Place'],
            collect($plain->json('data'))->pluck('name')->all()
        );
        $this->assertArrayNotHasKey('distance_km', $plain->json('data.0'));
    }

    public function test_radius_filter_drops_places_that_are_too_far(): void
    {
        SafePlace::create([
            'name' => 'Close Place',
            'category' => 'pharmacy',
            'address' => 'Dhanmondi',
            'latitude' => 23.7466,
            'longitude' => 90.3761,
            'status' => 'approved',
        ]);
        SafePlace::create([
            'name' => 'Distant Place',
            'category' => 'pharmacy',
            'address' => 'Badda',
            'latitude' => 23.7726,
            'longitude' => 90.4253,
            'status' => 'approved',
        ]);

        $this->getJson('/api/safe-places?latitude=23.7465&longitude=90.3760&radius_km=2')
            ->assertOk()
            ->assertJsonPath('count', 1)
            ->assertJsonPath('data.0.name', 'Close Place');
    }

    public function test_latitude_without_longitude_is_rejected(): void
    {
        $this->getJson('/api/safe-places?latitude=23.7465')
            ->assertUnprocessable()
            ->assertJsonValidationErrors(['longitude']);
    }

    public function test_non_admin_cannot_view_pending_safe_place_by_id(): void
    {
        $pending = SafePlace::create([
            'name' => 'Pending Clinic',
            'category' => 'hospital',
            'address' => 'Banani, Dhaka',
            'latitude' => 23.7937,
            'longitude' => 90.4066,
            'status' => 'pending',
        ]);

        $this->getJson("/api/safe-places/{$pending->id}")
            ->assertNotFound();
    }

    public function test_authenticated_user_can_suggest_a_safe_place_as_pending(): void
    {
        $this->postJson('/api/safe-places', [])->assertUnauthorized();

        $user = User::factory()->create(['role' => 'user']);
        Sanctum::actingAs($user);

        $response = $this->postJson('/api/safe-places', $this->suggestionPayload());

        $response->assertCreated()
            ->assertJsonPath('data.status', 'pending')
            ->assertJsonPath('data.approved_by', null)
            ->assertJsonPath('data.suggested_by', $user->id);

        $this->assertDatabaseHas('safe_places', [
            'name' => 'Uttara 24h Pharmacy',
            'status' => 'pending',
            'suggested_by' => $user->id,
            'opening_hours' => 'Open 24 hours',
            'reason' => 'Open all night, well lit, and a guard stands at the door.',
        ]);
    }

    public function test_suggestion_requires_a_reason_of_at_least_15_characters(): void
    {
        Sanctum::actingAs(User::factory()->create(['role' => 'user']));

        // Missing reason.
        $payload = $this->suggestionPayload();
        unset($payload['reason']);
        $this->postJson('/api/safe-places', $payload)
            ->assertUnprocessable()
            ->assertJsonValidationErrors(['reason']);

        // Too short (11 characters).
        $this->postJson('/api/safe-places', $this->suggestionPayload(['reason' => 'Looks safe.']))
            ->assertUnprocessable()
            ->assertJsonValidationErrors(['reason']);

        // Exactly 15 characters is accepted.
        $this->postJson('/api/safe-places', $this->suggestionPayload(['reason' => '123456789012345']))
            ->assertCreated();

        $this->assertDatabaseCount('safe_places', 1);
    }

    public function test_suggestion_requires_a_map_location(): void
    {
        Sanctum::actingAs(User::factory()->create(['role' => 'user']));

        $payload = $this->suggestionPayload();
        unset($payload['latitude'], $payload['longitude']);

        $this->postJson('/api/safe-places', $payload)
            ->assertUnprocessable()
            ->assertJsonValidationErrors(['latitude', 'longitude']);
    }

    public function test_web_form_endpoint_saves_suggestion_to_database_as_pending(): void
    {
        // This is the exact URL the Blade page posts to (session login, not token).
        $user = User::factory()->create(['role' => 'user']);

        $this->actingAs($user)
            ->postJson('/safe-places/data', $this->suggestionPayload(['name' => 'Web Form Pharmacy']))
            ->assertCreated()
            ->assertJsonPath('data.status', 'pending');

        $this->assertDatabaseHas('safe_places', [
            'name' => 'Web Form Pharmacy',
            'status' => 'pending',
            'suggested_by' => $user->id,
        ]);
    }

    public function test_pending_suggestion_stays_hidden_until_admin_approves_it(): void
    {
        $user = User::factory()->create(['role' => 'user']);
        $admin = User::factory()->create(['role' => 'admin']);

        $this->actingAs($user)
            ->postJson('/safe-places/data', $this->suggestionPayload(['name' => 'Waiting List Place']))
            ->assertCreated();

        $place = SafePlace::where('name', 'Waiting List Place')->firstOrFail();

        // Not in the public directory while pending.
        $this->actingAs($user)
            ->getJson('/safe-places/data')
            ->assertOk()
            ->assertJsonPath('count', 0);

        // Admin sees it in the waiting list, with the reason, and the pending counter.
        $this->actingAs($admin)
            ->getJson('/safe-places/data?status=pending')
            ->assertOk()
            ->assertJsonPath('count', 1)
            ->assertJsonPath('pending_count', 1)
            ->assertJsonPath('data.0.reason', 'Open all night, well lit, and a guard stands at the door.');

        // Admin approves; now everybody can see it.
        $this->actingAs($admin)
            ->putJson("/safe-places/data/{$place->id}", ['status' => 'approved'])
            ->assertOk()
            ->assertJsonPath('data.approved_by', $admin->id);

        $this->actingAs($user)
            ->getJson('/safe-places/data')
            ->assertOk()
            ->assertJsonPath('count', 1)
            ->assertJsonMissingPath('data.0.reason');
    }

    public function test_non_admin_cannot_update_or_delete_safe_place(): void
    {
        $place = SafePlace::create([
            'name' => 'Test Place',
            'category' => 'police_station',
            'address' => 'Mirpur 10',
            'latitude' => 23.8069,
            'longitude' => 90.3687,
            'status' => 'pending',
        ]);

        $user = User::factory()->create(['role' => 'user']);
        Sanctum::actingAs($user);

        $this->putJson("/api/safe-places/{$place->id}", ['status' => 'approved'])
            ->assertForbidden();

        $this->deleteJson("/api/safe-places/{$place->id}")
            ->assertForbidden();
    }

    public function test_admin_can_approve_list_pending_and_delete_safe_place(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        Sanctum::actingAs($admin);

        $place = SafePlace::create([
            'name' => 'Pending Help Desk',
            'category' => 'women_help_desk',
            'address' => 'Gulshan 2, Dhaka',
            'latitude' => 23.7925,
            'longitude' => 90.4078,
            'status' => 'pending',
        ]);

        $this->getJson('/api/safe-places?status=pending')
            ->assertOk()
            ->assertJsonPath('count', 1);

        $this->putJson("/api/safe-places/{$place->id}", ['status' => 'approved'])
            ->assertOk()
            ->assertJsonPath('data.status', 'approved')
            ->assertJsonPath('data.approved_by', $admin->id);

        $this->deleteJson("/api/safe-places/{$place->id}")
            ->assertOk();

        $this->assertDatabaseMissing('safe_places', ['id' => $place->id]);
    }

    public function test_authenticated_web_user_can_view_safe_places_page(): void
    {
        $this->withoutVite();
        $user = User::factory()->create(['role' => 'user']);

        $this->actingAs($user)
            ->get('/safe-places')
            ->assertOk()
            ->assertSee('Safe Places Directory');
    }
}
