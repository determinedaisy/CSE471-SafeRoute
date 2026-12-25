<?php

namespace App\Http\Controllers\Safety;

use App\Http\Controllers\Controller;
use App\Models\SafetyReport;
use App\Models\User;
use App\Safety\Verification\Models\Confirmation;
use App\Safety\Verification\Models\Consent;
use App\Safety\Verification\Models\LocationPing;
use App\Safety\Verification\Models\SafetyNotification;
use App\Safety\Verification\Models\TopReporterApproval;
use App\Safety\Verification\ReporterStanding;
use App\Safety\Verification\ReportVerifier;
use Illuminate\Http\Request;

class ConfirmationController extends Controller
{
    public function consent(Request $request)
    {
        $c = Consent::firstOrCreate(['user_id' => $request->user()->id]);

        return response()->json([
            'share_location' => (bool) $c->share_location,
            'email_requests' => (bool) $c->email_requests,
        ]);
    }

    public function saveConsent(Request $request)
    {
        $data = $request->validate([
            'share_location' => 'required|boolean',
            'email_requests' => 'required|boolean',
        ]);

        $c = Consent::updateOrCreate(
            ['user_id' => $request->user()->id],
            [
                'share_location' => $data['share_location'],
                'email_requests' => $data['share_location'] && $data['email_requests'],
            ]
        );

        if (! $c->share_location) {
            LocationPing::where('user_id', $c->user_id)->delete();
        }

        return response()->json([
            'share_location' => (bool) $c->share_location,
            'email_requests' => (bool) $c->email_requests,
        ]);
    }

    public function ping(Request $request)
    {
        $data = $request->validate([
            'latitude' => 'required|numeric|between:-90,90',
            'longitude' => 'required|numeric|between:-180,180',
        ]);

        $userId = $request->user()->id;

        if (! Consent::where('user_id', $userId)->where('share_location', true)->exists()) {
            return response()->json(['stored' => false]);
        }

        LocationPing::create([
            'user_id' => $userId,
            'latitude' => round($data['latitude'], 7),
            'longitude' => round($data['longitude'], 7),
            'recorded_at' => now(),
        ]);

        if (random_int(1, 20) === 1) {
            LocationPing::where(
                'recorded_at',
                '<',
                now()->subHours((int) config('safety_confirm.ping_retention_hours'))
            )->delete();
        }

        return response()->json(['stored' => true]);
    }

    /**
     * Refresh invitations for the CURRENT top five.
     * This also invites new entrants and does not grant former top-five members
     * permission after they fall out of the ranking.
     */
    private function refreshTopFiveInvitations(ReportVerifier $verifier, ReporterStanding $standing): void
    {
        $needed = (int) config('safety_confirm.confirmations_needed', 2);
        $topIds = collect($standing->topReporterIds())->map(fn ($id) => (int) $id)->all();

        if (! $topIds) {
            return;
        }

        $readyReportIds = Confirmation::query()
            ->select('report_id')
            ->where('decision', 'confirmed')
            ->whereIn('user_id', User::where('role', 'commuter')->select('id'))
            ->groupBy('report_id')
            ->havingRaw('COUNT(DISTINCT user_id) >= ?', [$needed])
            ->pluck('report_id');

        if ($readyReportIds->isEmpty()) {
            return;
        }

        $reports = SafetyReport::query()
            ->whereIn('id', $readyReportIds)
            ->where('status', 'pending')
            ->get(['id', 'user_id']);

        foreach ($reports as $report) {
            if ($verifier->hasTopReporterApproval($report)) {
                continue;
            }

            foreach ($topIds as $topId) {
                if ($topId === (int) $report->user_id) {
                    continue;
                }

                SafetyNotification::firstOrCreate(
                    [
                        'user_id' => $topId,
                        'report_id' => $report->id,
                        'type' => 'top_five_approval_request',
                    ],
                    [
                        'title' => 'Top-five approval requested',
                        'body' => 'This report has received enough commuter confirmations. As a current top-five reporter, you can review it. Admin approval is still required afterward.',
                    ]
                );
            }
        }
    }

    public function notifications(
        Request $request,
        ReportVerifier $verifier,
        ReporterStanding $standing
    ) {
        $userId = $request->user()->id;

        $this->refreshTopFiveInvitations($verifier, $standing);

        $rows = SafetyNotification::where('user_id', $userId)
            ->latest()
            ->limit(30)
            ->get();

        $reportIds = $rows->pluck('report_id')->filter()->all();

        $reports = SafetyReport::with('category:id,name')
            ->whereIn('id', $reportIds)
            ->get()
            ->keyBy('id');

        $mine = Confirmation::where('user_id', $userId)
            ->whereIn('report_id', $reportIds)
            ->pluck('decision', 'report_id');

        $topApprovalExists = TopReporterApproval::whereIn('report_id', $reportIds)
            ->pluck('report_id')
            ->unique()
            ->flip();

        $topIds = collect($standing->topReporterIds())
            ->map(fn ($id) => (int) $id)
            ->all();

        $isTop = in_array((int) $userId, $topIds, true);
        $isCommuter = $request->user()->role === 'commuter';

        return response()->json([
            'unread' => SafetyNotification::where('user_id', $userId)
                ->whereNull('read_at')
                ->count(),

            'items' => $rows->map(function ($n) use (
                $reports,
                $mine,
                $topApprovalExists,
                $verifier,
                $userId,
                $isTop,
                $isCommuter
            ) {
                $report = $reports[$n->report_id] ?? null;
                $myApproval = $report
                    ? TopReporterApproval::where('report_id', $report->id)
                        ->where('user_id', $userId)
                        ->exists()
                    : false;

                $canTopApprove = $n->type === 'top_five_approval_request'
                    && $report
                    && $report->status === 'pending'
                    && $isCommuter
                    && $isTop
                    && $report->user_id !== $userId
                    && ! isset($topApprovalExists[$report->id])
                    && $verifier->confirmedCommuterCount($report) >= (int) config('safety_confirm.confirmations_needed', 2);

                return [
                    'id' => $n->id,
                    'type' => $n->type,
                    'title' => $n->title,
                    'body' => $n->body,
                    'read' => $n->read_at !== null,
                    'created_at' => $n->created_at?->toIso8601String(),
                    'report_id' => $n->report_id,
                    'my_decision' => $mine[$n->report_id] ?? null,
                    'can_act' => $n->type === 'confirm_request'
                        && $report
                        && $report->status === 'pending'
                        && ! isset($mine[$n->report_id]),
                    'my_top_approval' => $myApproval,
                    'can_top_approve' => $canTopApprove,
                ];
            })->values(),
        ]);
    }

    public function readAll(Request $request)
    {
        SafetyNotification::where('user_id', $request->user()->id)
            ->whereNull('read_at')
            ->update(['read_at' => now()]);

        return response()->json(['ok' => true]);
    }

    public function respond(Request $request, SafetyReport $report, ReportVerifier $verifier)
    {
        $data = $request->validate(['decision' => 'required|in:confirm,decline']);

        $result = $verifier->respond($request->user(), $report, $data['decision']);

        return response()->json($result, $result['ok'] ? 200 : 403);
    }

    public function topApprove(Request $request, SafetyReport $report, ReportVerifier $verifier)
    {
        $result = $verifier->approveAsTopReporter($request->user(), $report);

        return response()->json($result, $result['ok'] ? 200 : 403);
    }
}
