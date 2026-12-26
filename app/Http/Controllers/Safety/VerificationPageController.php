<?php

namespace App\Http\Controllers\Safety;

use App\Http\Controllers\API\ReportController;
use App\Http\Controllers\Controller;
use App\Models\SafetyReport;
use App\Models\User;
use App\Safety\Verification\Models\{Confirmation, Consent, PointEvent, SafetyNotification, TopReporterApproval, UserProfile};
use App\Safety\Verification\{ReporterStanding, ReportVerifier};
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class VerificationPageController extends Controller
{
    public function show(Request $request, ReportVerifier $verifier, ReporterStanding $standing)
    {
        $me = $request->user();

        if ($me->role === 'admin') {
            return view('safety.admin', [
                'credits' => PointEvent::where('type', 'confirmation_given')->latest('id')->limit(50)->get(),
                'flagged' => UserProfile::where('false_reports', '>', 0)->get(),
                'names' => User::pluck('name', 'id'),
            ]);
        }

        $pending = SafetyReport::with('category:id,name')->where('status', 'pending')
            ->where('user_id', '!=', $me->id)
            ->latest('id')->limit(100)->get()
            ->each(function ($r) use ($verifier) {
                $r->confirms = $verifier->confirmedCommuterCount($r);
                $r->top = $verifier->hasTopReporterApproval($r);
                $r->ready = $verifier->communityChecksComplete($r);
            });

        $data = ['pending' => $pending, 'needed' => (int) config('safety_confirm.confirmations_needed', 2)];
        $data['asked'] = SafetyNotification::where('user_id', $me->id)->where('type', 'confirm_request')->pluck('report_id')->flip();
        $data['mine'] = Confirmation::where('user_id', $me->id)->latest('id')->get();
        $data['reports'] = SafetyReport::with('category:id,name')->whereIn('id', $data['mine']->pluck('report_id'))->get()->keyBy('id');
        $data['earned'] = PointEvent::where('user_id', $me->id)->where('type', 'confirmation_given')->pluck('points', 'report_id');
        $data['profile'] = $standing->profile($me->id);
        $data['rank'] = $standing->rankOf($me->id);
        $data['isTop'] = $standing->isTopReporter($me->id);
        $data['consent'] = Consent::firstOrCreate(['user_id' => $me->id]);
        SafetyNotification::where('user_id', $me->id)->whereNull('read_at')->update(['read_at' => now()]);

        return view('safety.verification', $data);
    }

    public function consent(Request $request)
    {
        app(ConfirmationController::class)->saveConsent($request);

        return back()->with('msg', 'Preferences saved.');
    }

    public function respond(Request $request, SafetyReport $report, ReportVerifier $verifier)
    {
        $data = $request->validate(['decision' => 'required|in:confirm,decline']);

        return back()->with('msg', $verifier->respond($request->user(), $report, $data['decision'])['message']);
    }

    public function decide(Request $request, SafetyReport $report)
    {
        abort_unless($request->user()->role === 'admin', 403);
        if ($report->status !== 'pending') {
            return back()->with('msg', 'That report has already been decided.');
        }

        $false = $request->input('action') === 'false';
        $request->merge(['status' => $request->input('action') === 'approve' ? 'confirmed' : 'rejected',
            'remarks' => $false ? 'False report' : null]);

        DB::transaction(function () use ($request, $report, $false) {
            app(ReportController::class)->verify($request, $report);
            if (! $false) {
                return;
            }
            $profile = app(ReporterStanding::class)->profile($report->user_id);
            $profile->false_reports++;
            $rule = config('safety.verification.suspension');
            if ($profile->false_reports % $rule['strikes'] === 0) {
                $profile->suspended_until = now()->addDays($rule['days']);
                $profile->suspension_reason = 'Repeated false reports.';
            }
            $profile->save();
        });

        return back()->with('msg', $false ? 'Rejected as false. A strike was recorded.' : 'Decision saved.');
    }

    public function lift(Request $request, User $user)
    {
        abort_unless($request->user()->role === 'admin', 403);
        UserProfile::where('user_id', $user->id)->update(['suspended_until' => null, 'suspension_reason' => null]);

        return back()->with('msg', 'Suspension lifted.');
    }
}
