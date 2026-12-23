<?php

namespace App\Safety\Verification;

use App\Models\SafetyReport;
use App\Models\User;
use App\Safety\Verification\Models\Confirmation;
use App\Safety\Verification\Models\SafetyNotification;
use App\Safety\Verification\Models\TopReporterApproval;

class ReportVerifier
{
    public function __construct(private ReporterStanding $standing)
    {
    }

    public function confirmedCommuterCount(SafetyReport $report): int
    {
        return Confirmation::query()
            ->where('report_id', $report->id)
            ->where('decision', 'confirmed')
            ->whereIn('user_id', User::where('role', 'commuter')->select('id'))
            ->count();
    }

    public function hasTopReporterApproval(SafetyReport $report): bool
    {
        $approval = TopReporterApproval::where('report_id', $report->id)->first();

        if (! $approval) {
            return false;
        }

        $eligible = User::where('id', $approval->user_id)
            ->where('role', 'commuter')
            ->exists();

        return $eligible && $this->standing->isTopReporter((int) $approval->user_id);
    }

    public function communityChecksComplete(SafetyReport $report): bool
    {
        return $this->confirmedCommuterCount($report) >= (int) config('safety_confirm.confirmations_needed', 2)
            && $this->hasTopReporterApproval($report);
    }

    public function respond(User $user, SafetyReport $report, string $decision): array
    {
        if ($report->user_id === $user->id) {
            return ['ok' => false, 'message' => 'You cannot respond to your own report.'];
        }

        if ($report->status !== 'pending') {
            return ['ok' => false, 'message' => 'This report is no longer waiting for confirmation.'];
        }

        if ($user->role !== 'commuter') {
            return ['ok' => false, 'message' => 'Only commuter accounts can confirm reports.'];
        }

        if (Confirmation::where('report_id', $report->id)->where('user_id', $user->id)->exists()) {
            return ['ok' => false, 'message' => 'You have already responded to this report.'];
        }

        $isTop = $this->standing->isTopReporter($user->id);

        $asked = SafetyNotification::where('user_id', $user->id)
            ->where('report_id', $report->id)
            ->where('type', 'confirm_request')
            ->exists();

        if (! $isTop && ! $asked) {
            return ['ok' => false, 'message' => 'You were not asked to confirm this report.'];
        }

        SafetyNotification::where('user_id', $user->id)
            ->where('report_id', $report->id)
            ->whereNull('read_at')
            ->update(['read_at' => now()]);

        if ($decision === 'decline') {
            Confirmation::create([
                'report_id' => $report->id,
                'user_id' => $user->id,
                'decision' => 'declined',
            ]);

            return [
                'ok' => true,
                'message' => 'Thanks. Not confirming is never counted against you.',
                'status' => $report->status,
            ];
        }

        Confirmation::create([
            'report_id' => $report->id,
            'user_id' => $user->id,
            'decision' => 'confirmed',
        ]);

        $this->standing->award($user->id, 'confirmation_given', $report->id);

        $confirmed = $this->confirmedCommuterCount($report);
        $needed = (int) config('safety_confirm.confirmations_needed', 2);

        if ($confirmed >= $needed) {
            $this->notifyCurrentTopFive($report);

            $message = 'Two commuter confirmations received. Waiting for a current top-five reporter approval and final admin review.';
        } else {
            $remaining = $needed - $confirmed;
            $message = "Thanks for confirming. {$confirmed}/{$needed} commuter confirmations received; {$remaining} more needed.";
        }

        return [
            'ok' => true,
            'message' => $message,
            'status' => $report->fresh()->status,
        ];
    }

    public function approveAsTopReporter(User $user, SafetyReport $report): array
    {
        if ($report->user_id === $user->id) {
            return ['ok' => false, 'message' => 'You cannot approve your own report.'];
        }

        if ($report->status !== 'pending') {
            return ['ok' => false, 'message' => 'This report is no longer waiting for approval.'];
        }

        if ($user->role !== 'commuter' || ! $this->standing->isTopReporter($user->id)) {
            return ['ok' => false, 'message' => 'Only a current top-five commuter reporter can approve this stage.'];
        }

        $needed = (int) config('safety_confirm.confirmations_needed', 2);

        if ($this->confirmedCommuterCount($report) < $needed) {
            return ['ok' => false, 'message' => "The report needs {$needed} independent commuter confirmations first."];
        }

        if ($this->hasTopReporterApproval($report)) {
            return ['ok' => false, 'message' => 'A top-five reporter has already approved this report.'];
        }

        TopReporterApproval::firstOrCreate([
            'report_id' => $report->id,
            'user_id' => $user->id,
        ]);

        SafetyNotification::where('user_id', $user->id)
            ->where('report_id', $report->id)
            ->where('type', 'top_five_approval_request')
            ->whereNull('read_at')
            ->update(['read_at' => now()]);

        return [
            'ok' => true,
            'message' => 'Top-five approval recorded. The report is still pending until an admin approves it.',
            'status' => $report->fresh()->status,
        ];
    }

    private function notifyCurrentTopFive(SafetyReport $report): void
    {
        foreach ($this->standing->topReporterIds() as $userId) {
            if ($userId === (int) $report->user_id) {
                continue;
            }

            SafetyNotification::firstOrCreate(
                [
                    'user_id' => $userId,
                    'report_id' => $report->id,
                    'type' => 'top_five_approval_request',
                ],
                [
                    'title' => 'Top-five approval requested',
                    'body' => 'This report has received enough commuter confirmations. As a current top-five reporter, you can review and approve it. Admin approval is still required afterward.',
                ]
            );
        }
    }

    public function celebrate(SafetyReport $report): void
    {
        $this->standing->award($report->user_id, 'report_verified', $report->id);

        SafetyNotification::firstOrCreate(
            [
                'user_id' => $report->user_id,
                'report_id' => $report->id,
                'type' => 'report_verified',
            ],
            [
                'title' => 'Your report was verified',
                'body' => 'Your report is now verified and shown on the heatmap. You earned points.',
            ]
        );
    }
}
