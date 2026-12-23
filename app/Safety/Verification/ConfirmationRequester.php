<?php

namespace App\Safety\Verification;

use App\Models\SafetyReport;
use App\Models\User;
use App\Safety\Notifications\SafetyMailer;
use App\Safety\Verification\Models\Consent;
use App\Safety\Verification\Models\LocationPing;
use App\Safety\Verification\Models\SafetyNotification;

// After a report is filed, asks people who agreed to share their location and were recorded near the
// incident (close in place and in time) to confirm it. In-app always; email only if they opted in.
class ConfirmationRequester
{
    public function __construct(private SafetyMailer $mailer)
    {
    }

    /** @return int how many people were asked */
    public function requestFor(SafetyReport $report): int
    {
        $cfg = config('safety_confirm');
        $report->loadMissing('category:id,name');
        $at = $report->incident_at;
        if (! $at) {
            return 0;
        }

        $radius = (float) $cfg['request_radius_m'];
        $lat = (float) $report->latitude;
        $lng = (float) $report->longitude;
        $padLat = $radius / 110540;
        $padLng = $radius / (111320 * max(0.2, cos(deg2rad($lat))));
        $tz = config('app.timezone');
        $window = (int) $cfg['request_window_minutes'];

        $pings = LocationPing::query()
            ->whereBetween('recorded_at', [$at->copy()->subMinutes($window)->setTimezone($tz), $at->copy()->addMinutes($window)->setTimezone($tz)])
            ->whereBetween('latitude', [$lat - $padLat, $lat + $padLat])
            ->whereBetween('longitude', [$lng - $padLng, $lng + $padLng])
            ->where('user_id', '!=', $report->user_id)
            ->whereIn('user_id', User::where('role', 'commuter')->select('id'))
            ->whereIn('user_id', Consent::where('share_location', true)->select('user_id'))
            ->get();

        // closest recorded position per person
        $nearest = [];
        foreach ($pings as $p) {
            $d = $this->metres($lat, $lng, (float) $p->latitude, (float) $p->longitude);
            if ($d <= $radius && (! isset($nearest[$p->user_id]) || $d < $nearest[$p->user_id])) {
                $nearest[$p->user_id] = $d;
            }
        }
        asort($nearest);
        $ids = array_slice(array_keys($nearest), 0, (int) $cfg['max_requests']);
        if (! $ids) {
            return 0;
        }

        $users = User::whereIn('id', $ids)->get()->keyBy('id');
        $consents = Consent::whereIn('user_id', $ids)->get()->keyBy('user_id');
        $category = $this->categoryLabel($report);
        $when = $at->format('j M, g:i A');
        $where = $report->address ?: 'a place near you';
        $asked = 0;

        foreach ($ids as $id) {
            $user = $users[$id] ?? null;
            if (! $user) {
                continue;
            }

            $note = SafetyNotification::firstOrCreate(
                ['user_id' => $id, 'report_id' => $report->id, 'type' => 'confirm_request'],
                [
                    'title' => 'Can you confirm an incident near you?',
                    'body'  => "An incident was reported ({$category}) near {$where} around {$when}. You were recorded nearby. If you saw or know about it, please confirm. Not confirming never counts against you.",
                ]
            );
            if (! $note->wasRecentlyCreated) {
                continue;
            }
            $asked++;

            if (($consents[$id]->email_requests ?? false) && $user->email) {
                $link = url('/safety/report?tab=requests');
                $html = '<p>Hi ' . e($user->name) . ',</p>'
                    . '<p>An incident was reported (<strong>' . e($category) . '</strong>) near ' . e($where) . ' around ' . e($when) . '. '
                    . 'You were recorded nearby, so we are asking if you can confirm it.</p>'
                    . '<p><a href="' . e($link) . '">Open SafeRoute to respond</a></p>'
                    . '<p>Not confirming never counts against you. You can turn these emails off in the Requests tab.</p>';

                if ($this->mailer->send($user->email, 'Can you confirm an incident near you?', $html)) {
                    $note->update(['emailed_at' => now()]);
                }
            }
        }

        return $asked;
    }

    private function categoryLabel(SafetyReport $report): string
    {
        $name = $report->category->name ?? 'incident';

        return $name === 'Other' ? ($report->custom_category ?: 'Other') : $name;
    }

    private function metres(float $lat1, float $lng1, float $lat2, float $lng2): float
    {
        $r = 6371000;
        $dLat = deg2rad($lat2 - $lat1);
        $dLng = deg2rad($lng2 - $lng1);
        $a = sin($dLat / 2) ** 2 + cos(deg2rad($lat1)) * cos(deg2rad($lat2)) * sin($dLng / 2) ** 2;

        return 2 * $r * asin(min(1, sqrt($a)));
    }
}
