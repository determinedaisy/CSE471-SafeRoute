<?php

namespace App\Http\Controllers\Safety;

use App\Http\Controllers\Controller;
use App\Models\SafetyReport;
use App\Safety\Verification\Models\Confirmation;
use App\Safety\Verification\Models\Consent;
use App\Safety\Verification\Models\LocationPing;
use App\Safety\Verification\Models\SafetyNotification;
use App\Safety\Verification\ReportVerifier;
use Illuminate\Http\Request;

// Consent, location pings, the Requests tab and the confirm / can't-confirm answers.
class ConfirmationController extends Controller
{
    // GET /verification/consent
    public function consent(Request $request)
    {
        $c = Consent::firstOrCreate(['user_id' => $request->user()->id]);

        return response()->json(['share_location' => (bool) $c->share_location, 'email_requests' => (bool) $c->email_requests]);
    }

    // PUT /verification/consent
    public function saveConsent(Request $request)
    {
        $data = $request->validate(['share_location' => 'required|boolean', 'email_requests' => 'required|boolean']);

        $c = Consent::updateOrCreate(
            ['user_id' => $request->user()->id],
            ['share_location' => $data['share_location'], 'email_requests' => $data['share_location'] && $data['email_requests']]
        );

        if (! $c->share_location) {
            LocationPing::where('user_id', $c->user_id)->delete();   // turning sharing off also deletes what was stored
        }

        return response()->json(['share_location' => (bool) $c->share_location, 'email_requests' => (bool) $c->email_requests]);
    }

    // POST /verification/ping   (only stored while the person has agreed to share)
    public function ping(Request $request)
    {
        $data = $request->validate(['latitude' => 'required|numeric|between:-90,90', 'longitude' => 'required|numeric|between:-180,180']);
        $userId = $request->user()->id;

        if (! Consent::where('user_id', $userId)->where('share_location', true)->exists()) {
            return response()->json(['stored' => false]);
        }

        LocationPing::create([
            'user_id'     => $userId,
            'latitude'    => round($data['latitude'], 7),
            'longitude'   => round($data['longitude'], 7),
            'recorded_at' => now(),
        ]);

        if (random_int(1, 20) === 1) {   // tidy up old pings now and then
            LocationPing::where('recorded_at', '<', now()->subHours((int) config('safety_confirm.ping_retention_hours')))->delete();
        }

        return response()->json(['stored' => true]);
    }

    // GET /verification/notifications
    public function notifications(Request $request)
    {
        $userId = $request->user()->id;
        $rows = SafetyNotification::where('user_id', $userId)->latest()->limit(30)->get();

        $reportIds = $rows->pluck('report_id')->filter()->all();
        $reports = SafetyReport::with('category:id,name')->whereIn('id', $reportIds)->get()->keyBy('id');
        $mine = Confirmation::where('user_id', $userId)->whereIn('report_id', $reportIds)->pluck('decision', 'report_id');

        return response()->json([
            'unread' => SafetyNotification::where('user_id', $userId)->whereNull('read_at')->count(),
            'items'  => $rows->map(function ($n) use ($reports, $mine) {
                $report = $reports[$n->report_id] ?? null;

                return [
                    'id'          => $n->id,
                    'type'        => $n->type,
                    'title'       => $n->title,
                    'body'        => $n->body,
                    'read'        => $n->read_at !== null,
                    'created_at'  => $n->created_at?->toIso8601String(),
                    'report_id'   => $n->report_id,
                    'my_decision' => $mine[$n->report_id] ?? null,
                    'can_act'     => $n->type === 'confirm_request' && $report && $report->status === 'pending' && ! isset($mine[$n->report_id]),
                ];
            })->values(),
        ]);
    }

    // POST /verification/notifications/read-all
    public function readAll(Request $request)
    {
        SafetyNotification::where('user_id', $request->user()->id)->whereNull('read_at')->update(['read_at' => now()]);

        return response()->json(['ok' => true]);
    }

    // POST /verification/reports/{report}/respond   decision = confirm | decline
    public function respond(Request $request, SafetyReport $report, ReportVerifier $verifier)
    {
        $data = $request->validate(['decision' => 'required|in:confirm,decline']);
        $result = $verifier->respond($request->user(), $report, $data['decision']);

        return response()->json($result, $result['ok'] ? 200 : 403);
    }
}
