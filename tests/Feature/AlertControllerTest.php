<?php

namespace Tests\Feature;

use App\Models\Notification;
use App\Models\SosAlert;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Laravel\Sanctum\Sanctum;
use Tests\TestCase;

class AlertControllerTest extends TestCase
{
    use RefreshDatabase;

    public function test_authenticated_user_can_create_sos_alert(): void
    {
        $user = User::factory()->create();

        Sanctum::actingAs($user);

        $response = $this->postJson('/api/alerts', [
            'latitude' => 23.8103,
            'longitude' => 90.4125,
            'message' => 'Please contact me. I need assistance.',
        ]);

        $response->assertCreated()
            ->assertJsonPath('alert.alert_type', 'sos')
            ->assertJsonPath('alert.status', 'active')
            ->assertJsonPath('notifications_created', 0);

        $this->assertDatabaseHas('sos_alerts', [
            'user_id' => $user->id,
            'alert_type' => 'sos',
            'status' => 'active',
            'message' => 'Please contact me. I need assistance.',
        ]);

        $this->assertDatabaseCount('sos_alerts', 1);
        $this->assertDatabaseCount('notifications', 0);
    }

    public function test_only_verified_selected_contacts_receive_notification_records(): void
    {
        $user = User::factory()->create();

        Sanctum::actingAs($user);

        // Verified and selected: should be included.
        $eligibleContact = $user->trustedContacts()->create([
            'name' => 'Eligible Contact',
            'phone' => '+8801711111111',
            'priority_order' => 1,
            'is_selected_for_sos' => true,
            'phone_verified_at' => now(),
        ]);

        // Selected but unverified: must be excluded.
        $unverifiedContact = $user->trustedContacts()->create([
            'name' => 'Unverified Contact',
            'phone' => '+8801722222222',
            'priority_order' => 2,
            'is_selected_for_sos' => true,
            'phone_verified_at' => null,
        ]);

        // Verified but not selected: must be excluded.
        $unselectedContact = $user->trustedContacts()->create([
            'name' => 'Unselected Contact',
            'phone' => '+8801733333333',
            'priority_order' => 3,
            'is_selected_for_sos' => false,
            'phone_verified_at' => now(),
        ]);

        // Another user's contact: must never be included.
        $otherUser = User::factory()->create();

        $otherContact = $otherUser->trustedContacts()->create([
            'name' => 'Other User Contact',
            'phone' => '+8801744444444',
            'priority_order' => 1,
            'is_selected_for_sos' => true,
            'phone_verified_at' => now(),
        ]);

        $response = $this->postJson('/api/alerts', [
            'message' => 'SOS test message',
        ]);

        $response->assertCreated()
            ->assertJsonPath('notifications_created', 1);

        $this->assertDatabaseCount('notifications', 1);

        $this->assertDatabaseHas('notifications', [
            'trusted_contact_id' => $eligibleContact->id,
            'user_id' => $user->id,
            'status' => 'pending',
            'type' => 'sms',
            'recipient' => $eligibleContact->phone,
        ]);

        $this->assertDatabaseMissing('notifications', [
            'trusted_contact_id' => $unverifiedContact->id,
        ]);

        $this->assertDatabaseMissing('notifications', [
            'trusted_contact_id' => $unselectedContact->id,
        ]);

        $this->assertDatabaseMissing('notifications', [
            'trusted_contact_id' => $otherContact->id,
        ]);
    }

    public function test_saved_sos_message_is_used_when_no_message_is_submitted(): void
    {
        $user = User::factory()->create();

        $user->sosPreference()->create([
            'preset_message' => 'My saved emergency message.',
        ]);

        Sanctum::actingAs($user);

        $response = $this->postJson('/api/alerts', []);

        $response->assertCreated()
            ->assertJsonPath(
                'alert.message',
                'My saved emergency message.'
            );

        $this->assertDatabaseHas('sos_alerts', [
            'user_id' => $user->id,
            'message' => 'My saved emergency message.',
        ]);
    }

    public function test_unauthenticated_user_cannot_create_sos_alert(): void
    {
        $response = $this->postJson('/api/alerts', [
            'message' => 'Test alert',
        ]);

        $response->assertUnauthorized();

        $this->assertDatabaseCount('sos_alerts', 0);
        $this->assertDatabaseCount('notifications', 0);
    }

public function test_analytics_returns_user_alert_counts_and_average_response_time(): void
{
    $user = User::factory()->create();
    $otherUser = User::factory()->create();

    Sanctum::actingAs($user);

    $sosAlert = SosAlert::create([
        'user_id' => $user->id,
        'alert_type' => 'sos',
        'status' => 'resolved',
        'message' => 'SOS test',
        'triggered_at' => now()->subHours(2),
    ]);

    SosAlert::create([
        'user_id' => $user->id,
        'alert_type' => 'missed_checkin',
        'status' => 'resolved',
        'message' => 'Missed check-in test',
        'triggered_at' => now()->subHour(),
    ]);

    // This alert belongs to another user and must not be counted.
    SosAlert::create([
        'user_id' => $otherUser->id,
        'alert_type' => 'sos',
        'status' => 'active',
        'message' => 'Another user alert',
        'triggered_at' => now(),
    ]);

    Notification::create([
        'user_id' => $user->id,
        'sos_alert_id' => $sosAlert->id,
        'type' => 'sms',
        'recipient' => '+8801711111111',
        'message' => 'SOS test',
        'status' => 'acknowledged',
        'sent_at' => now()->subSeconds(120),
        'acknowledged_at' => now(),
    ]);

    $response = $this->getJson('/api/alerts/analytics');

    $response->assertOk()
        ->assertJsonPath('analytics.total_alerts', 2)
        ->assertJsonPath('analytics.sos_alerts', 1)
        ->assertJsonPath('analytics.missed_checkins', 1)
        ->assertJsonPath('analytics.average_response_time_seconds', 7200);
}

public function test_timeline_returns_daily_alert_counts_for_authenticated_user(): void
{
    $user = User::factory()->create();
    $otherUser = User::factory()->create();

    Sanctum::actingAs($user);

    $today = now()->startOfDay();
    $yesterday = now()->subDay()->startOfDay();

    foreach ([now()->setTime(9, 0), now()->setTime(15, 0)] as $time) {
        SosAlert::create([
            'user_id' => $user->id,
            'alert_type' => 'sos',
            'status' => 'resolved',
            'message' => 'Test alert',
            'triggered_at' => $time,
        ]);
    }

    SosAlert::create([
        'user_id' => $user->id,
        'alert_type' => 'missed_checkin',
        'status' => 'resolved',
        'message' => 'Yesterday alert',
        'triggered_at' => $yesterday->copy()->setTime(12, 0),
    ]);

    // Another user's alert must not appear in this timeline.
    SosAlert::create([
        'user_id' => $otherUser->id,
        'alert_type' => 'sos',
        'status' => 'active',
        'message' => 'Private alert',
        'triggered_at' => $today->copy()->setTime(11, 0),
    ]);

    $response = $this->getJson('/api/alerts/timeline');

    $response->assertOk()
        ->assertJsonCount(2, 'timeline')
        ->assertJsonPath('timeline.0.total_alerts', 1)
        ->assertJsonPath('timeline.1.total_alerts', 2);
}
public function test_admin_can_view_alerts_from_all_users(): void
{
    $admin = User::factory()->create(['role' => 'admin']);
    $userOne = User::factory()->create();
    $userTwo = User::factory()->create();

    SosAlert::create([
        'user_id' => $userOne->id,
        'alert_type' => 'sos',
        'status' => 'active',
        'message' => 'User one alert',
        'triggered_at' => now(),
    ]);

    SosAlert::create([
        'user_id' => $userTwo->id,
        'alert_type' => 'sos',
        'status' => 'active',
        'message' => 'User two alert',
        'triggered_at' => now(),
    ]);

    $response = $this->actingAs($admin)
        ->getJson(route('alerts.data'));

    $response->assertOk()
        ->assertJsonCount(2, 'alerts');
}

public function test_non_admin_cannot_access_admin_alert_log(): void
{
    $commuter = User::factory()->create(['role' => 'commuter']);

    $this->actingAs($commuter)
        ->get(route('alerts.data'))
        ->assertForbidden();
}
}
