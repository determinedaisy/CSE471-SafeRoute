<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Models\ReportVerification;
use App\Models\SafetyCategory;
use App\Models\SafetyReport;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;

class ReportController extends Controller
{
    // Votes needed to verify or reject a report (kept at 1 so two test users can demo it).
    private const VERIFY_THRESHOLD = 1;

    // The incident cannot be in the future (compared in Dhaka time).
    private function assertNotFuture(string $date, string $time): void
    {
        $at = Carbon::createFromFormat('Y-m-d H:i', "$date $time", 'Asia/Dhaka');

        if ($at->isFuture()) {
            throw ValidationException::withMessages([
                'incident_time' => 'The incident cannot be in the future.',
            ]);
        }
    }

    private function severityFor(?int $categoryId): int
    {
        $name = $categoryId ? SafetyCategory::find($categoryId)?->name : null;

        return SafetyReport::SEVERITY[$name ?? ''] ?? 1;
    }

    // GET /categories
    public function categories()
    {
        return SafetyCategory::orderBy('name')->get(['id', 'name']);
    }

    // GET /reports  (the logged-in user's own reports)
    public function index(Request $request)
    {
        return SafetyReport::with('category:id,name')
            ->where('user_id', $request->user()->id)
            ->latest('id')
            ->get();
    }

    // GET /reports/pending  (other people's pending reports this user has not voted on)
    public function pending(Request $request)
    {
        $uid = $request->user()->id;

        return SafetyReport::with('category:id,name')
            ->where('status', 'pending')
            ->where('user_id', '!=', $uid)
            ->whereDoesntHave('verifications', fn ($q) => $q->where('verified_by', $uid))
            ->latest('id')
            ->limit(20)
            ->get();
    }

    // GET /reports/{report}
    public function show(SafetyReport $report)
    {
        return $report->load('category:id,name');
    }

    // POST /reports  (always starts as pending)
    public function store(Request $request)
    {
        $data = $request->validate([
            'category_id'          => 'required|exists:safety_categories,id',
            'description'          => 'required|string|max:500',
            'incident_date'        => 'required|date_format:Y-m-d',
            'incident_time'        => 'required|date_format:H:i',
            'latitude'             => 'required|numeric|between:-90,90',
            'longitude'            => 'required|numeric|between:-180,180',
            'address'              => 'nullable|string|max:255',
            'ai_edited'            => 'sometimes|boolean',
            'original_description' => 'nullable|string|max:500',
        ]);

        $this->assertNotFuture($data['incident_date'], $data['incident_time']);
        $ai = (bool) ($data['ai_edited'] ?? false);

        $report = SafetyReport::create([
            'user_id'              => $request->user()->id,
            'category_id'          => $data['category_id'],
            'description'          => $data['description'],
            'incident_date'        => $data['incident_date'],
            'incident_time'        => $data['incident_time'],
            'severity'             => $this->severityFor((int) $data['category_id']),
            'original_description' => $ai ? ($data['original_description'] ?? null) : null,
            'ai_edited'            => $ai,
            'latitude'             => $data['latitude'],
            'longitude'            => $data['longitude'],
            'address'              => $data['address'] ?? null,
            'status'               => 'pending',
        ]);

        return response()->json($report->load('category:id,name'), 201);
    }

    // PUT|PATCH /reports/{report}  (owner only; an edited report goes back to pending)
    public function update(Request $request, SafetyReport $report)
    {
        abort_if($report->user_id !== $request->user()->id, 403, 'You can only edit your own reports.');

        $data = $request->validate([
            'category_id'          => 'sometimes|exists:safety_categories,id',
            'description'          => 'sometimes|string|max:500',
            'incident_date'        => 'sometimes|date_format:Y-m-d',
            'incident_time'        => 'sometimes|date_format:H:i',
            'latitude'             => 'sometimes|numeric|between:-90,90',
            'longitude'            => 'sometimes|numeric|between:-180,180',
            'address'              => 'nullable|string|max:255',
            'ai_edited'            => 'sometimes|boolean',
            'original_description' => 'nullable|string|max:500',
        ]);

        $fields = collect($data)->only([
            'category_id', 'description', 'incident_date', 'incident_time', 'latitude', 'longitude', 'address',
        ])->all();

        if (isset($data['incident_date']) || isset($data['incident_time'])) {
            $date = $data['incident_date'] ?? $report->incident_date;
            $time = $data['incident_time'] ?? $report->incident_time;
            $this->assertNotFuture($date, $time);
            $fields['incident_date'] = $date;
            $fields['incident_time'] = $time;
        }
        if (isset($data['category_id'])) {
            $fields['severity'] = $this->severityFor((int) $data['category_id']);
        }
        if (array_key_exists('ai_edited', $data)) {
            $fields['ai_edited'] = (bool) $data['ai_edited'];
            $fields['original_description'] = $fields['ai_edited']
                ? ($data['original_description'] ?? $report->original_description)
                : null;
        }

        $report->verifications()->delete();   // old votes no longer apply to the edited report
        $report->update($fields + ['status' => 'pending']);

        return $report->fresh()->load('category:id,name');
    }

    // DELETE /reports/{report}  (owner or admin)
    public function destroy(Request $request, SafetyReport $report)
    {
        $isAdmin = $request->user()->role === 'admin';
        abort_if($report->user_id !== $request->user()->id && ! $isAdmin, 403, 'You can only delete your own reports.');

        if ($isAdmin && $report->user_id !== $request->user()->id && $report->user?->email) {
            try {
                \Illuminate\Support\Facades\Mail::to($report->user->email)->send(
                    \App\Mail\ReportStatusMail::fromReport($report, 'removed')
                );
            } catch (\Throwable $e) {
                \Illuminate\Support\Facades\Log::warning('Report removed email failed: ' . $e->getMessage());
            }
        }

        $report->delete();

        return response()->json(['message' => 'Report deleted']);
    }

    // POST /reports/{report}/verify  (community verification)
    public function verify(Request $request, SafetyReport $report)
    {
        abort_if($report->user_id === $request->user()->id, 403, 'You cannot verify your own report.');
        abort_if($report->status !== 'pending', 409, 'This report has already been reviewed.');

        $data = $request->validate([
            'status'  => 'required|in:confirmed,rejected',
            'remarks' => 'nullable|string|max:255',
        ]);

        ReportVerification::updateOrCreate(
            ['report_id' => $report->id, 'verified_by' => $request->user()->id],
            $data
        );

        if ($report->verifications()->where('status', 'confirmed')->count() >= self::VERIFY_THRESHOLD) {
            $report->update(['status' => 'verified']);
            if ($report->user?->email) {
                try {
                    \Illuminate\Support\Facades\Mail::to($report->user->email)->send(
                        \App\Mail\ReportStatusMail::fromReport($report, 'verified')
                    );
                } catch (\Throwable $e) {
                    \Illuminate\Support\Facades\Log::warning('Report verified email failed: ' . $e->getMessage());
                }
            }
        } elseif ($report->verifications()->where('status', 'rejected')->count() >= self::VERIFY_THRESHOLD) {
            $report->update(['status' => 'rejected']);
        }

        return response()->json([
            'message'       => 'Vote recorded',
            'report_status' => $report->fresh()->status,
        ]);
    }
}
