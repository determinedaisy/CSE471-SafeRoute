<?php

namespace App\Safety\Verification;

use App\Safety\Verification\Models\PointEvent;
use App\Safety\Verification\Models\UserProfile;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

class ReporterStanding
{
    private const COUNTERS = [
        'report_verified' => 'verified_reports',
        'confirmation_given' => 'confirmations_given',
    ];

    public function profile(int $userId): UserProfile
    {
        return UserProfile::firstOrCreate(['user_id' => $userId]);
    }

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

    public function rankOf(int $userId): ?int
    {
        $me = UserProfile::query()
            ->where('user_id', $userId)
            ->whereHas('user', fn ($q) => $q->where('role', 'commuter'))
            ->first();

        if (! $me || $me->points <= 0) {
            return null;
        }

        $ahead = UserProfile::query()
            ->whereHas('user', fn ($q) => $q->where('role', 'commuter'))
            ->where(function ($q) use ($me) {
                $q->where('points', '>', $me->points)
                    ->orWhere(function ($q) use ($me) {
                        $q->where('points', $me->points)
                            ->where('verified_reports', '>', $me->verified_reports);
                    })
                    ->orWhere(function ($q) use ($me) {
                        $q->where('points', $me->points)
                            ->where('verified_reports', $me->verified_reports)
                            ->where('user_id', '<', $me->user_id);
                    });
            })
            ->count();

        return $ahead + 1;
    }

    public function isTopReporter(int $userId): bool
    {
        $rank = $this->rankOf($userId);

        return $rank !== null
            && $rank <= (int) config('safety.verification.top_n');
    }

    public function topReporterIds(): array
    {
        return UserProfile::query()
            ->whereHas('user', fn ($q) => $q->where('role', 'commuter'))
            ->where('points', '>', 0)
            ->orderByDesc('points')
            ->orderByDesc('verified_reports')
            ->orderBy('user_id')
            ->limit((int) config('safety.verification.top_n'))
            ->pluck('user_id')
            ->map(fn ($id) => (int) $id)
            ->all();
    }

    public function ranking(int $limit, ?int $viewerId = null): Collection
    {
        return UserProfile::query()
            ->with('user:id,name')
            ->whereHas('user', fn ($q) => $q->where('role', 'commuter'))
            ->where('points', '>', 0)
            ->orderByDesc('points')
            ->orderByDesc('verified_reports')
            ->orderBy('user_id')
            ->limit($limit)
            ->get()
            ->values()
            ->map(fn ($p, $i) => [
                'rank' => $i + 1,
                'name' => $p->user->name ?? 'Unknown',
                'points' => $p->points,
                'verified_reports' => $p->verified_reports,
                'badge' => $this->badgeFor($i + 1, $p->points),
                'is_me' => $viewerId !== null && $p->user_id === $viewerId,
            ]);
    }

    public function badgeFor(?int $rank, int $points): ?array
    {
        if ($rank === null || $rank > (int) config('safety.verification.top_n')) {
            return null;
        }

        foreach (config('safety.verification.badge_tiers') as $key => $minPoints) {
            if ($points >= $minPoints) {
                return ['key' => $key, 'label' => ucfirst($key)];
            }
        }

        return null;
    }
}
