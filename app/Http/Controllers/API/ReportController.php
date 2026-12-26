<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Mail\ReportStatusMail;
use App\Models\ReportVerification;
use App\Models\SafetyCategory;
use App\Models\SafetyReport;
use App\Models\User;
use App\Safety\Verification\ConfirmationRequester;
use App\Safety\Verification\Models\Confirmation;
use App\Safety\Verification\ReporterEligibility;
use App\Safety\Verification\ReportVerifier;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\Validation\ValidationException;

class ReportController extends Controller
{
    private function isAdmin(Request $request): bool
    {
        return $request->user()?->role === 'admin';
    }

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

    // "Other" lets the user type their own category. Any other category ignores the text.
    private function customCategoryFor(int $categoryId, ?string $text): ?string
    {
        $isOther = SafetyCategory::where('id', $categoryId)->where('name', 'Other')->exists();
        if (! $isOther) {
            return null;
        }

        $text = trim((string) $text);
        if ($text === '') {
            throw ValidationException::withMessages(['custom_category' => 'Please type your category.']);
        }

        return $text;
    }

    // GET /categories
    public function categories()
    {
        return SafetyCategory::orderBy('name')->get(['id', 'name']);
    }

    // GET /reports  (always the caller's OWN reports, admins included)
    public function index(Request $request)
    {
        return SafetyReport::with('category:id,name')
            ->where('user_id', $request->user()->id)
            ->latest('id')
            ->get();
    }

    // GET /reports/review?status=pending|verified|rejected|all  (ADMIN ONLY)
    // Every commuter's reports, with who posted them and what the admin decided.
    public function review(Request $request)
    {
        abort_unless($this->isAdmin($request), 403, 'Admin access required.');

        $status = $request->input('status', 'pending');
        abort_unless(in_array($status, ['pending', 'verified', 'rejected', 'all'], true), 422, 'status must be pending, verified, rejected or all.');

        $query = SafetyReport::with(['category:id,name', 'user:id,name,email,phone']);
        if ($status !== 'all') {
            $query->where('status', $status);
        }
        $reports = $query->latest('id')->limit(200)->get();

        $reportIds = $reports->pluck('id');

        $votes = ReportVerification::whereIn('report_id', $reportIds)
            ->latest('id')->get()->unique('report_id')->keyBy('report_id');

        $admins = User::whereIn('id', $votes->pluck('verified_by'))->pluck('name', 'id');

        $commuterIds = User::where('role', 'commuter')->select('id');

        $confirmationCounts = Confirmation::query()
            ->whereIn('report_id', $reportIds)
            ->where('decision', 'confirmed')
            ->whereIn('user_id', $commuterIds)
            ->selectRaw('report_id, COUNT(DISTINCT user_id) AS total')
            ->groupBy('report_id')
            ->pluck('total', 'report_id');

        $topApproved = \App\Safety\Verification\Models\TopReporterApproval::whereIn('report_id', $reportIds)
            ->pluck('report_id')
            ->flip();

        $needed = (int) config('safety_confirm.confirmations_needed', 2);

        return response()->json([
            'counts' => SafetyReport::selectRaw('status, COUNT(*) AS n')->groupBy('status')->pluck('n', 'status'),
            'reports' => $reports->map(function ($r) use ($votes, $admins, $confirmationCounts, $topApproved, $needed) {
                $v = $votes->get($r->id);
                $commuterCount = (int) ($confirmationCounts[$r->id] ?? 0);
                $hasTopApproval = isset($topApproved[$r->id]);

                return array_merge($r->toArray(), [
                    'community_progress' => [
                        'commuter_confirmations' => $commuterCount,
                        'required_confirmations' => $needed,
                        'top_five_approved' => $hasTopApproval,
                    ],
                    'community_ready' => $commuterCount >= $needed && $hasTopApproval,
                    'review' => $v ? [
                        'decision' => $v->status,
                        'remarks' => $v->remarks,
                        'by' => $admins[$v->verified_by] ?? null,
                        'at' => $v->updated_at?->toIso8601String(),
                    ] : null,
                ]);
            })->values(),
        ]);
    }

    // GET /reports/{report}  (the owner, or an admin)
    public function show(Request $request, SafetyReport $report)
    {
        abort_unless($report->user_id === $request->user()->id || $this->isAdmin($request), 403, 'You can only view your own reports.');

        return $report->load('category:id,name');
    }

    // POST /reports  (always starts as pending until an admin approves it)
    public function store(Request $request)
    {
        // New accounts wait before reporting, and suspended reporters can't file (admins are exempt).
        $eligibility = app(ReporterEligibility::class)->check($request->user());
        if (! $eligibility['ok']) {
            return response()->json(['message' => $eligibility['reason'], 'code' => $eligibility['code']], 403);
        }

        $data = $request->validate([
            'category_id'          => 'required|exists:safety_categories,id',
            'custom_category'      => 'nullable|string|max:60',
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
        $custom = $this->customCategoryFor((int) $data['category_id'], $data['custom_category'] ?? null);   // validate before anything is saved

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

        $report->setCustomCategory($custom);

        // Ask consenting people who were near the incident to confirm it. Runs after the response is sent,
        // and a failure here never affects the report that was just filed.
        app()->terminating(function () use ($report) {
            try {
                app(ConfirmationRequester::class)->requestFor($report->fresh());
            } catch (\Throwable $e) {
                report($e);
            }
        });

        return response()->json($report->load('category:id,name'), 201);
    }

    // PUT|PATCH /reports/{report}  (owner only; an edited report goes back to pending)
    public function update(Request $request, SafetyReport $report)
    {
        abort_if($report->user_id !== $request->user()->id, 403, 'You can only edit your own reports.');

        $data = $request->validate([
            'category_id'          => 'sometimes|exists:safety_categories,id',
            'custom_category'      => 'nullable|string|max:60',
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
        $custom = $report->custom_category;
        if (isset($data['category_id']) || array_key_exists('custom_category', $data)) {
            $custom = $this->customCategoryFor(
                (int) ($data['category_id'] ?? $report->category_id),
                $data['custom_category'] ?? $report->custom_category
            );
        }
        if (array_key_exists('ai_edited', $data)) {
            $fields['ai_edited'] = (bool) $data['ai_edited'];
            $fields['original_description'] = $fields['ai_edited']
                ? ($data['original_description'] ?? $report->original_description)
                : null;
        }

        $report->verifications()->delete();   // the old admin decision no longer applies to the edited report
        Confirmation::where('report_id', $report->id)->delete();   // nor do confirmations of the old version
        \App\Safety\Verification\Models\TopReporterApproval::where('report_id', $report->id)->delete();
        \App\Safety\Verification\Models\SafetyNotification::where('report_id', $report->id)
            ->where('type', 'top_five_approval_request')
            ->delete();

        $report->update($fields + ['status' => 'pending']);
        $report->setCustomCategory($custom);

        return $report->fresh()->load('category:id,name');
    }

    // DELETE /reports/{report}  (owner only)
    public function destroy(Request $request, SafetyReport $report)
    {
        abort_if($report->user_id !== $request->user()->id, 403, 'You can only delete your own reports.');

        $report->delete();

        return response()->json(['message' => 'Report deleted']);
    }

    // POST /reports/{report}/verify  (ADMIN ONLY)
    // confirmed = approve and publish on the heatmap, rejected = keep it off the heatmap.
    public function verify(Request $request, SafetyReport $report)
    {
        abort_unless($this->isAdmin($request), 403, 'Only an admin can approve or reject reports.');

        $data = $request->validate([
            'status'  => 'required|in:confirmed,rejected',
            'remarks' => 'nullable|string|max:255',
        ]);

        if ($data['status'] === 'confirmed') {
            $commuterCount = Confirmation::query()
                ->where('report_id', $report->id)
                ->where('decision', 'confirmed')
                ->whereIn('user_id', User::where('role', 'commuter')->select('id'))
                ->distinct()
                ->count('user_id');

            $needed = (int) config('safety_confirm.confirmations_needed', 2);

            $hasTopApproval = app(ReportVerifier::class)->hasTopReporterApproval($report);

            if ($commuterCount < $needed || ! $hasTopApproval) {
                return response()->json([
                    'message' => 'Approval is locked until the required commuter confirmations and separate top-five approval are complete.',
                    'commuter_confirmations' => $commuterCount,
                    'required_confirmations' => $needed,
                    'top_five_approved' => $hasTopApproval,
                ], 422);
            }
        }

        ReportVerification::updateOrCreate(
            ['report_id' => $report->id, 'verified_by' => $request->user()->id],
            ['status' => $data['status'], 'remarks' => $data['remarks'] ?? null]
        );

        $previousStatus = $report->status;
        $report->update(['status' => $data['status'] === 'confirmed' ? 'verified' : 'rejected']);

        // Email the author, but only when the status really changed.
        if ($report->status !== $previousStatus && $report->user?->email) {
            try {
                Mail::to($report->user->email)->send(
                    ReportStatusMail::fromReport($report, $report->status === 'verified' ? 'verified' : 'removed')
                );
            } catch (\Throwable $e) {
                Log::warning('Report status email failed: ' . $e->getMessage());
            }
        }

        if ($data['status'] === 'confirmed') {
            app(ReportVerifier::class)->celebrate($report);   // points + notification for the author
        }

        return response()->json([
            'message'       => $data['status'] === 'confirmed' ? 'Report approved and published.' : 'Report rejected.',
            'report_status' => $report->status,
        ]);
    }
}
