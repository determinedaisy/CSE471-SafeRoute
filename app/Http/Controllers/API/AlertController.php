<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Models\SosAlert;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class AlertController extends Controller
{
    // Retrieve all alerts belonging to the logged-in user
    public function index(Request $request)
    {
        $alerts = SosAlert::where('user_id', $request->user()->id)
            ->with('notifications')
            ->orderBy('triggered_at', 'desc')
            ->get();

        return response()->json([
            'message' => 'Alert history retrieved successfully',
            'alerts' => $alerts,
        ], 200);
    }

    // Retrieve one alert belonging to the logged-in user
    public function show(Request $request, $id)
    {
        $alert = SosAlert::where('user_id', $request->user()->id)
            ->with('notifications')
            ->find($id);

        if (!$alert) {
            return response()->json([
                'message' => 'Alert not found',
            ], 404);
        }

        return response()->json([
            'message' => 'Alert details retrieved successfully',
            'alert' => $alert,
        ], 200);
    }

    // Retrieve alert summary statistics
    public function analytics(Request $request)
    {
        $userId = $request->user()->id;

        $totalAlerts = SosAlert::where('user_id', $userId)->count();

        $sosAlerts = SosAlert::where('user_id', $userId)
            ->where('alert_type', 'sos')
            ->count();

        $missedCheckins = SosAlert::where('user_id', $userId)
            ->where('alert_type', 'missed_checkin')
            ->count();

        $averageResponseTime = DB::table('notifications')
            ->join('sos_alerts', 'notifications.sos_alert_id', '=', 'sos_alerts.id')
            ->where('sos_alerts.user_id', $userId)
            ->whereNotNull('notifications.sent_at')
            ->whereNotNull('notifications.acknowledged_at')
            ->selectRaw('AVG(TIMESTAMPDIFF(SECOND, notifications.sent_at, notifications.acknowledged_at)) as average_seconds')
            ->value('average_seconds');

        return response()->json([
            'message' => 'Alert analytics retrieved successfully',
            'analytics' => [
                'total_alerts' => $totalAlerts,
                'sos_alerts' => $sosAlerts,
                'missed_checkins' => $missedCheckins,
                'average_response_time_seconds' => $averageResponseTime !== null
                    ? round($averageResponseTime, 2)
                    : null,
            ],
        ], 200);
    }

    // Retrieve alert counts grouped by date
    public function timeline(Request $request)
    {
        $timeline = SosAlert::where('user_id', $request->user()->id)
            ->selectRaw('DATE(triggered_at) as alert_date, COUNT(*) as total_alerts')
            ->groupBy('alert_date')
            ->orderBy('alert_date')
            ->get();

        return response()->json([
            'message' => 'Alert timeline retrieved successfully',
            'timeline' => $timeline,
        ], 200);
    }
}
