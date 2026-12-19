<?php

namespace App\Safety\Verification;

use App\Models\SafetyReport;
use App\Models\User;
use App\Safety\Verification\Models\Confirmation;
use App\Safety\Verification\Models\SafetyNotification;

// Turns confirmations into a verified report.
//   - Only people who were asked (they were near the incident) or a top-ranked reporter may confirm.
//   - A top-N reporter (not the author) verifies the report immediately.
//   - Otherwise it needs config('safety_confirm.confirmations_needed') independent confirmations.
//   - Declining or never answering is never counted against anyone.
class ReportVerifier
{
    public function __construct(private ReporterStanding $standing)
    {
    }

    /** @return array{ok: bool, message: string, status?: string} */
    public function respond(User $user, SafetyReport $report, string $decision): array
    {
        if ($report->user_id === $user->id) {
            return ['ok' => false, 'message' => 'You cannot respond to your own report.'];
        }
        if ($report->status !== 'pending') {
            return ['ok' => false, 'message' => 'This report is no longer waiting for confirmation.'];
        }

        $isTop = $this->standing->isTopReporter($user->id);
        $asked = SafetyNotification::where('user_id', $user->id)->where('report_id', $report->id)->where('type', 'confirm_request')->exists();
        if (! $isTop && ! $asked) {
            return ['ok' => false, 'message' => 'You were not asked to confirm this report.'];
        }

        SafetyNotification::where('user_id', $user->id)->where('report_id', $report->id)->whereNull('read_at')->update(['read_at' => now()]);

        if ($decision === 'decline') {
            Confirmation::updateOrCreate(['report_id' => $report->id, 'user_id' => $user->id], ['decision' => 'declined']);

            return ['ok' => true, 'message' => 'Thanks. Not confirming is never counted against you.', 'status' => $report->status];
        }

        Confirmation::updateOrCreate(['report_id' => $report->id, 'user_id' => $user->id], ['decision' => 'confirmed']);
        $this->standing->award($user->id, 'confirmation_given', $report->id);

        $confirmed = Confirmation::where('report_id', $report->id)->where('decision', 'confirmed')->count();
        if ($isTop) {
            $this->markVerified($report);
            $message = 'Confirmed. As a top reporter your confirmation verified this report.';
        } elseif ($confirmed >= (int) config('safety_confirm.confirmations_needed')) {
            $this->markVerified($report);
            $message = 'Confirmed. Enough people confirmed, so the report is now verified.';
        } else {
            $message = 'Thanks for confirming. The report needs one more independent confirmation.';
        }

        return ['ok' => true, 'message' => $message, 'status' => $report->fresh()->status];
    }

    // Pending -> verified, then reward the author.
    public function markVerified(SafetyReport $report): void
    {
        if ($report->status !== 'pending') {
            return;
        }
        $report->update(['status' => 'verified']);
        $this->celebrate($report);
    }

    // Points and a notification for the author. Safe to call more than once (also used when an admin approves).
    public function celebrate(SafetyReport $report): void
    {
        $this->standing->award($report->user_id, 'report_verified', $report->id);

        SafetyNotification::firstOrCreate(
            ['user_id' => $report->user_id, 'report_id' => $report->id, 'type' => 'report_verified'],
            ['title' => 'Your report was verified', 'body' => 'Your report is now verified and shown on the heatmap. You earned points.']
        );
    }
}
