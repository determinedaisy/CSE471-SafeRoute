<?php

namespace App\Safety\Verification;

use App\Safety\Verification\Models\PointEvent;
use App\Safety\Verification\Models\UserProfile;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

// Points, ranking and badges for reporters.
// Ranking: most points first; ties go to more verified reports, then the older account.
// Badges: only the top N reporters (config 'top_n') can hold one, and which one depends on their points.
class ReporterStanding
{
    // Each point type adds to one counter on the profile.
    private const COUNTERS = [
        'report_verified'    => 'verified_reports',
        'confirmation_given' => 'confirmations_given',
    ];

    public function profile(int $userId): UserProfile
    {
        return UserProfile::firstOrCreate(['user_id' => $userId]);
    }

    /** Gives points once per (user, report, type). Returns false if nothing was awarded. */
    public function award(int $userId, string $type, ?int $reportId = null): bool
    {
        $points = (int) config("safety.verification.points.$type", 0);
        if ($points <= 0) {
            return false;
        }

        return DB::transaction(function () use ($userId, $type, $reportId, $points) {
            $event = PointEvent::firstOrCreate(
                ['user_id' => $userId, 'report_id' => $reportId, 'type' => $type],
                ['points' => $points]
            );
            if (! $event->wasRecentlyCreated) {
                return false;
            }

            $profile = $this->profile($userId);
            $profile->increment('points', $points);
            if (isset(self::COUNTERS[$type])) {
                $profile->increment(self::COUNTERS[$type]);
            }

            return true;
        });
    }

    /** 1-based rank, or null while the user has no points. */
    public function rankOf(int $userId): ?int
    {
        $me = UserProfile::where('user_id', $userId)->first();
        if (! $me || $me->points <= 0) {
            return null;
        }

        $ahead = UserProfile::query()
            ->where('points', '>', $me->points)
            ->orWhere(fn ($q) => $q->where('points', $me->points)->where('verified_reports', '>', $me->verified_reports))
            ->orWhere(fn ($q) => $q->where('points', $me->points)->where('verified_reports', $me->verified_reports)->where('user_id', '<', $me->user_id))
            ->count();

        return $ahead + 1;
    }

    public function isTopReporter(int $userId): bool
    {
        $rank = $this->rankOf($userId);

        return $rank !== null && $rank <= (int) config('safety.verification.top_n');
    }

    /** @return Collection<int, array> */
    public function ranking(int $limit, ?int $viewerId = null): Collection
    {
        return UserProfile::query()
            ->with('user:id,name')
            ->where('points', '>', 0)
            ->orderByDesc('points')->orderByDesc('verified_reports')->orderBy('user_id')
            ->limit($limit)
            ->get()
            ->values()
            ->map(fn ($p, $i) => [
                'rank'             => $i + 1,
                'name'             => $p->user->name ?? 'Unknown',
                'points'           => $p->points,
                'verified_reports' => $p->verified_reports,
                'badge'            => $this->badgeFor($i + 1, $p->points),
                'is_me'            => $viewerId !== null && $p->user_id === $viewerId,
            ]);
    }

    /**
     * The badge a reporter holds. Add other titles later (e.g. "most verified reports") as extra
     * entries returned from here; the screen just lists whatever comes back.
     *
     * @return array{key: string, label: string}|null
     */
    public function badgeFor(?int $rank, int $points): ?array
    {
        if ($rank === null || $rank > (int) config('safety.verification.top_n')) {
            return null;
        }

        foreach (config('safety.verification.badge_tiers') as $key => $minPoints) {   // listed highest first
            if ($points >= $minPoints) {
                return ['key' => $key, 'label' => ucfirst($key)];
            }
        }

        return null;
    }
}
