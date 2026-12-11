<?php

namespace App\Http\Controllers;

use App\Models\Notification;
use App\Models\SosAlert;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class AcknowledgementController extends Controller
{
    /**
     * Display the public acknowledgement page.
     * GET requests never change acknowledgement data.
     */
    public function show(string $token)
    {
        $notification = Notification::query()
            ->where(
                'acknowledgement_token_hash',
                hash('sha256', $token)
            )
            ->firstOrFail();

        $alert = SosAlert::find($notification->sos_alert_id);

        if (
            $notification->acknowledged_at !== null ||
            $notification->acknowledgement_response !== null
        ) {
            $state = 'already_responded';
        } elseif (!$this->isAlertOpen($alert)) {
            $state = 'closed';
        } else {
            $state = 'open';
        }

        return view('acknowledgements.show', [
            'token' => $token,
            'state' => $state,
            'response' => $notification->acknowledgement_response,
        ]);
    }

    /**
     * Store one acknowledgement while the SOS alert is active.
     */
    public function store(Request $request, string $token)
    {
        $validated = $request->validate([
            'response' => [
                'required',
                'in:received,responding,unable_to_help',
            ],
        ]);

        $state = DB::transaction(function () use ($token, $validated) {
            $notification = Notification::query()
                ->where(
                    'acknowledgement_token_hash',
                    hash('sha256', $token)
                )
                ->lockForUpdate()
                ->firstOrFail();

            $alert = SosAlert::query()
                ->whereKey($notification->sos_alert_id)
                ->lockForUpdate()
                ->first();

            if (
                $notification->acknowledged_at !== null ||
                $notification->acknowledgement_response !== null
            ) {
                return 'already_responded';
            }

            if (!$this->isAlertOpen($alert)) {
                return 'closed';
            }

            $notification->acknowledgement_response = $validated['response'];
            $notification->acknowledged_at = now();
            $notification->save();

            return 'success';
        });

        return view('acknowledgements.show', [
            'token' => $token,
            'state' => $state,
            'response' => $validated['response'],
        ]);
    }

    /**
     * An SOS alert is open only while its status is active
     * and it has not been resolved.
     */
    private function isAlertOpen(?SosAlert $alert): bool
    {
        return $alert !== null
            && $alert->status === 'active'
            && $alert->resolved_at === null;
    }
}