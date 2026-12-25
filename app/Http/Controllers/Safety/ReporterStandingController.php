<?php

namespace App\Http\Controllers\Safety;

use App\Http\Controllers\Controller;
use App\Safety\Verification\ReporterEligibility;
use App\Safety\Verification\ReporterStanding;
use Illuminate\Http\Request;

// GET /safety/data/verification/me       the signed-in user's eligibility, points, rank and badge
// GET /safety/data/verification/ranking  the leaderboard shown under the report section
class ReporterStandingController extends Controller
{
    public function me(Request $request, ReporterEligibility $eligibility, ReporterStanding $standing)
    {
        $user = $request->user();
        $check = $eligibility->check($user);
        $profile = $standing->profile($user->id);
        $rank = $standing->rankOf($user->id);

        return response()->json([
            'eligible'            => $check['ok'],
            'code'                => $check['code'] ?? null,
            'reason'              => $check['reason'] ?? null,
            'eligible_from'       => $check['eligible_from'] ?? null,
            'points'              => $profile->points,
            'rank'                => $rank,
            'badge'               => $standing->badgeFor($rank, $profile->points),
            'verified_reports'    => $profile->verified_reports,
            'confirmations_given' => $profile->confirmations_given,
            'top_n'               => (int) config('safety.verification.top_n'),
            'badge_tiers'         => config('safety.verification.badge_tiers'),
        ]);
    }

    public function ranking(Request $request, ReporterStanding $standing)
    {
        return response()->json([
            'rows' => $standing->ranking(10, $request->user()->id),
        ]);
    }
}
