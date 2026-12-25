<?php

namespace App\Safety\Verification;

use App\Models\User;
use App\Safety\Verification\Models\UserProfile;

// Can this person file an incident report right now?
//   - admins always can
//   - new accounts wait config('safety.verification.min_account_age_days') days
//   - a suspension only stops reporting; login, SOS and everything else keep working
class ReporterEligibility
{
    /** @return array{ok: bool, code?: string, reason?: string, eligible_from?: string} */
    public function check(User $user): array
    {
        $cfg = config('safety.verification');

        if (in_array($user->role, $cfg['exempt_roles'], true)) {
            return ['ok' => true];
        }

        $days = (int) $cfg['min_account_age_days'];
        $eligibleFrom = $user->created_at?->copy()->addDays($days);
        if ($days > 0 && $eligibleFrom && $eligibleFrom->isFuture()) {
            return [
                'ok'            => false,
                'code'          => 'new_account',
                'reason'        => "New accounts must wait {$days} " . ($days === 1 ? 'day' : 'days') . ' before reporting. You can report from ' . $this->when($eligibleFrom) . '.',
                'eligible_from' => $eligibleFrom->toIso8601String(),
            ];
        }

        $profile = UserProfile::where('user_id', $user->id)->first();
        if ($profile && $profile->suspended_until && $profile->suspended_until->isFuture()) {
            return [
                'ok'            => false,
                'code'          => 'suspended',
                'reason'        => 'Your reporting is suspended until ' . $this->when($profile->suspended_until) . '.'
                    . ($profile->suspension_reason ? ' Reason: ' . $profile->suspension_reason : ''),
                'eligible_from' => $profile->suspended_until->toIso8601String(),
            ];
        }

        return ['ok' => true];
    }

    private function when($carbon): string
    {
        return $carbon->copy()->timezone('Asia/Dhaka')->format('j M Y, g:i A');
    }
}
