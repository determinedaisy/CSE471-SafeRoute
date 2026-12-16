<?php

namespace App\Console\Commands;

use App\Models\SosAlert;
use App\Services\SosNotifier;
use Illuminate\Console\Command;

/**
 * Checks every active SOS alert. If nobody acknowledged within the wait time,
 * re-sends the alert and notifies the next contact in priority order.
 *
 * Runs automatically every minute via the scheduler (php artisan schedule:work),
 * or by hand: php artisan sos:escalate
 */
class SosEscalate extends Command
{
    protected $signature = 'sos:escalate';

    protected $description = 'Re-send unacknowledged SOS alerts and notify the next trusted contact';

    public function handle(SosNotifier $notifier): int
    {
        // Only recent alerts, and at most 3 re-sends per alert (so old test alerts are never spammed)
        $alerts = SosAlert::where('status', 'active')
            ->whereNull('resolved_at')
            ->where('alert_type', 'sos')
            ->where('triggered_at', '>=', now()->subMinutes(30))
            ->where('escalation_count', '<', 3)
            ->get();

        foreach ($alerts as $alert) {
            if ($notifier->isAcknowledged($alert) || now()->lt($notifier->dueAt($alert))) {
                continue;
            }

            $result = $notifier->escalate($alert);

            $this->line("Alert #{$alert->id} escalated (#{$result['escalation_count']}). "
                . ($result['next_contact_notified']
                    ? 'Next contact: ' . $result['next_contact_notified']['name']
                    : 'No more contacts to add.'));
        }

        return self::SUCCESS;
    }
}
