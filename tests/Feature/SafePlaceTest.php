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

        $safePlacesMigration = require database_path('migrations/2026_12_03_203519_create_safe_places_table.php');
        $safePlacesMigration->up();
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

        $response = $this->postJson('/api/safe-places', [
            'name' => 'Uttara 24h Pharmacy',
            'category' => 'pharmacy',
            'address' => 'Sector 7, Uttara, Dhaka',
            'latitude' => 23.8759,
            'longitude' => 90.3795,
            'phone' => '01711000099',
        ]);

        $response->assertCreated()
            ->assertJsonPath('data.status', 'pending')
            ->assertJsonPath('data.approved_by', null);

        $this->assertDatabaseHas('safe_places', [
            'name' => 'Uttara 24h Pharmacy',
            'status' => 'pending',
        ]);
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
