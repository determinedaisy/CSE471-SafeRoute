<?php

namespace Tests\Feature;

use App\Models\Notification;
use App\Models\SosAlert;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AcknowledgementControllerTest extends TestCase
{
    use RefreshDatabase;

    private function createAcknowledgement(): array
    {
        $user = User::factory()->create();

        $token = str_repeat('a', 64);

        $alert = SosAlert::create([
            'user_id' => $user->id,
            'alert_type' => 'emergency',
            'message' => 'Test emergency',
            'status' => 'active',
            'triggered_at' => now()->subMinutes(10),
        ]);

        $notification = Notification::create([
            'user_id' => $user->id,
            'sos_alert_id' => $alert->id,
            'type' => 'sms',
            'recipient' => '+8801000000000',
            'message' => 'Test notification',
            'status' => 'pending',
            'acknowledgement_token_hash' => hash('sha256', $token),
        ]);

        return [$token, $alert, $notification];
    }

    public function test_public_contact_can_open_acknowledgement_page(): void
    {
        [$token] = $this->createAcknowledgement();

        $this->get(route('notifications.acknowledge.show', $token))
            ->assertOk()
            ->assertSee('received')
            ->assertSee('responding')
            ->assertSee('unable_to_help');
    }

    public function test_contact_can_submit_acknowledgement(): void
    {
        [$token, $alert, $notification] = $this->createAcknowledgement();

        $this->post(route('notifications.acknowledge.store', $token), [
            'response' => 'responding',
        ])->assertOk();

        $this->assertDatabaseHas('notifications', [
            'id' => $notification->id,
            'acknowledgement_response' => 'responding',
        ]);

        $this->assertNotNull($notification->fresh()->acknowledged_at);
    }

    public function test_acknowledgement_cannot_be_changed_after_first_response(): void
    {
        [$token, $alert, $notification] = $this->createAcknowledgement();

        $this->post(route('notifications.acknowledge.store', $token), [
            'response' => 'received',
        ])->assertOk();

        $this->post(route('notifications.acknowledge.store', $token), [
            'response' => 'unable_to_help',
        ])->assertOk();

        $this->assertDatabaseHas('notifications', [
            'id' => $notification->id,
            'acknowledgement_response' => 'received',
        ]);
    }

    public function test_closed_alert_cannot_be_acknowledged(): void
    {
        [$token, $alert, $notification] = $this->createAcknowledgement();

        $alert->update([
            'status' => 'resolved',
            'resolved_at' => now(),
        ]);

        $this->post(route('notifications.acknowledge.store', $token), [
            'response' => 'received',
        ])->assertOk();

        $this->assertDatabaseHas('notifications', [
            'id' => $notification->id,
            'acknowledgement_response' => null,
            'acknowledged_at' => null,
        ]);
    }

    public function test_commuter_alert_history_shows_contact_acknowledgement(): void
    {
        [$token, $alert, $notification] = $this->createAcknowledgement();

        // Contact submits a response.
        $this->post(route('notifications.acknowledge.store', $token), [
            'response' => 'received',
        ])->assertOk();

        // The commuter checks their alert history.
        $response = $this->actingAs(User::find($alert->user_id))
            ->getJson(route('my-alerts.data'))
            ->assertOk()
            ->assertJsonPath(
                'alerts.0.notifications.0.acknowledgement_response',
                'received'
            );

        // Confirm the acknowledgement timestamp is included.
        $this->assertNotNull(
            $response->json('alerts.0.notifications.0.acknowledged_at')
        );
    }

    public function test_invalid_acknowledgement_token_returns_404(): void
    {
        $this->get(route(
            'notifications.acknowledge.show',
            str_repeat('b', 64)
        ))->assertNotFound();
    }
}
