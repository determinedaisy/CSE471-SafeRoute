<?php

namespace Tests\Feature;

use App\Mail\ReportStatusMail;
use App\Mail\SosAlertBackupMail;
use App\Mail\TripCompletedMail;
use App\Mail\TripStartedMail;
use App\Mail\WeeklyRouteDigestMail;
use App\Models\SafePlace;
use App\Models\SafetyCategory;
use App\Models\SafetyReport;
use App\Models\SavedRoute;
use App\Models\SosAlert;
use App\Models\Trip;
use App\Models\TrustedContact;
use App\Models\User;
use App\Services\SosNotifier;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Mail;
use Tests\TestCase;

class Module3Member4Test extends TestCase
{
    use RefreshDatabase;

    public function test_trip_started_and_completed_send_emails(): void
    {
        Mail::fake();

        $user = User::factory()->create(['email' => 'commuter@example.com']);
        $this->actingAs($user, 'sanctum');

        $startRes = $this->postJson('/api/trips/start', [
            'start_location' => 'Dhanmondi',
            'destination' => 'BRACU',
            'travel_mode' => 'walking',
            'distance_km' => 5,
            'estimated_duration_minutes' => 60,
        ]);

        $startRes->assertStatus(201);
        Mail::assertSent(TripStartedMail::class, fn ($mail) => $mail->hasTo('commuter@example.com') && str_contains($mail->render(), 'Dhanmondi'));

        $tripId = $startRes->json('data.id');
        $completeRes = $this->patchJson("/api/trips/{$tripId}/complete");

        $completeRes->assertStatus(200);
        Mail::assertSent(TripCompletedMail::class, fn ($mail) => $mail->hasTo('commuter@example.com'));
    }

    public function test_sos_notifier_sends_backup_email_to_trusted_contact(): void
    {
        Mail::fake();

        $user = User::factory()->create(['name' => 'Ayesha']);
        $trip = Trip::create([
            'user_id' => $user->id,
            'start_location' => 'Dhanmondi',
            'destination' => 'Gulshan',
            'travel_mode' => 'walking',
            'status' => 'emergency',
            'started_at' => now(),
        ]);

        $contact = TrustedContact::create([
            'user_id' => $user->id,
            'name' => 'Karim',
            'phone' => '+8801711111111',
            'email' => 'karim@example.com',
            'relationship' => 'Brother',
            'priority_order' => 1,
            'is_verified' => true,
        ]);

        $alert = SosAlert::create([
            'user_id' => $user->id,
            'trip_id' => $trip->id,
            'alert_type' => 'manual_sos',
            'triggered_at' => now(),
            'message' => 'Help needed at Dhanmondi 27',
            'status' => 'active',
        ]);

        app(SosNotifier::class)->notifyContact($alert, $contact, 'Help needed at Dhanmondi 27');

        Mail::assertSent(SosAlertBackupMail::class, fn ($mail) => $mail->hasTo('karim@example.com'));
    }

    public function test_admin_removing_report_sends_status_email(): void
    {
        Mail::fake();

        $reporter = User::factory()->create(['email' => 'reporter@example.com']);
        $admin = User::factory()->create(['role' => 'admin']);
        $category = SafetyCategory::create(['name' => 'Poor Lighting']);

        $report = SafetyReport::create([
            'user_id' => $reporter->id,
            'category_id' => $category->id,
            'description' => 'Broken streetlight',
            'address' => 'Road 27, Dhanmondi',
            'latitude' => 23.7508,
            'longitude' => 90.3721,
            'severity' => 3,
            'status' => 'pending',
        ]);

        $this->actingAs($admin, 'sanctum')
            ->postJson("/api/reports/{$report->id}/verify", ['status' => 'rejected'])
            ->assertStatus(200);

        Mail::assertSent(ReportStatusMail::class, fn ($mail) => $mail->hasTo('reporter@example.com'));
    }

    public function test_weekly_digest_command_sends_email_for_opted_in_user(): void
    {
        Mail::fake();

        $user = User::factory()->create([
            'email' => 'digest@example.com',
            'weekly_digest_enabled' => true,
        ]);

        SavedRoute::create([
            'user_id' => $user->id,
            'name' => 'Home to Uni',
            'start_location' => 'Dhanmondi',
            'destination' => 'Gulshan',
            'travel_mode' => 'walking',
            'distance_km' => 5,
            'estimated_duration_minutes' => 60,
        ]);

        $category = SafetyCategory::create(['name' => 'Theft']);
        SafetyReport::create([
            'user_id' => $user->id,
            'category_id' => $category->id,
            'description' => 'Phone snatching',
            'address' => 'Dhanmondi Lake',
            'latitude' => 23.7465,
            'longitude' => 90.3745,
            'severity' => 4,
            'status' => 'verified',
        ]);

        \Illuminate\Support\Facades\Http::fake(['nominatim.openstreetmap.org/*' => \Illuminate\Support\Facades\Http::response([['lat' => '23.7461', 'lon' => '90.3742']])]);

        $this->artisan('saferoute:send-weekly-digest')->assertExitCode(0);

        Mail::assertSent(WeeklyRouteDigestMail::class, fn ($mail) => $mail->hasTo('digest@example.com'));
    }

    public function test_nearby_along_route_returns_approved_places_within_300m(): void
    {
        $user = User::factory()->create();
        $this->actingAs($user, 'sanctum');

        SafePlace::create([
            'name' => 'Dhanmondi 24/7 Pharmacy',
            'category' => 'pharmacy',
            'address' => 'Road 27, Dhanmondi',
            'latitude' => 23.7462,
            'longitude' => 90.3743,
            'opening_hours' => 'Open 24 hours',
            'status' => 'approved',
        ]);

        SafePlace::create([
            'name' => 'Far Away Hospital',
            'category' => 'hospital',
            'address' => 'Uttara',
            'latitude' => 23.8759,
            'longitude' => 90.3795,
            'opening_hours' => 'Open 24 hours',
            'status' => 'approved',
        ]);

        $res = $this->postJson('/api/safe-places/nearby-route', [
            'points' => [
                ['lat' => 23.7461, 'lng' => 90.3742],
            ],
            'radius_meters' => 300,
        ]);

        $res->assertStatus(200)
            ->assertJsonCount(1, 'data')
            ->assertJsonPath('data.0.name', 'Dhanmondi 24/7 Pharmacy')
            ->assertJsonPath('data.0.opening_hours', 'Open 24 hours');
    }
}
