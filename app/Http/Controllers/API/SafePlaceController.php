<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Models\SafePlace;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class SafePlaceController extends Controller
{
    /**
     * List safe places with optional category, area, and status filters.
     */
    public function index(Request $request): JsonResponse
    {
        $query = SafePlace::query()->with('approver:id,name,role');
        $isAdmin = $request->user()?->role === 'admin';

        $status = $request->query('status', 'approved');
        if (! $isAdmin) {
            $query->where('status', 'approved');
        } elseif ($status !== 'all') {
            $query->where('status', $status);
        }

        if ($request->filled('category') && $request->query('category') !== 'all') {
            $query->where('category', $request->query('category'));
        }

        if ($request->filled('area')) {
            $area = $request->query('area');
            $query->where(function ($q) use ($area) {
                $q->where('address', 'like', "%{$area}%")
                    ->orWhere('name', 'like', "%{$area}%")
                    ->orWhere('description', 'like', "%{$area}%");
            });
        }

        $places = $query->orderBy('name')->get();

        return response()->json([
            'count' => $places->count(),
            'data' => $places,
        ]);
    }

    /**
     * Show a single safe place by ID.
     */
    public function show(Request $request, int $id): JsonResponse
    {
        $place = SafePlace::with('approver:id,name,role')->find($id);

        if (! $place) {
            return response()->json(['message' => 'Safe place not found.'], 404);
        }

        if ($place->status !== 'approved' && $request->user()?->role !== 'admin') {
            return response()->json(['message' => 'Safe place not found.'], 404);
        }

        return response()->json(['data' => $place]);
    }

    /**
     * Suggest a new safe place (created as pending until admin approval).
     */
    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'category' => ['required', 'string', 'max:100'],
            'description' => ['nullable', 'string'],
            'address' => ['required', 'string', 'max:255'],
            'latitude' => ['required', 'numeric', 'between:-90,90'],
            'longitude' => ['required', 'numeric', 'between:-180,180'],
            'phone' => ['nullable', 'string', 'max:30'],
        ]);

        $place = SafePlace::create([
            ...$validated,
            'status' => 'pending',
            'approved_by' => null,
        ]);

        return response()->json([
            'message' => 'Safe place suggestion submitted for admin approval.',
            'data' => $place,
        ], 201);
    }

    /**
     * Update a safe place or approve/reject a pending suggestion (admin only).
     */
    public function update(Request $request, int $id): JsonResponse
    {
        if ($request->user()?->role !== 'admin') {
            return response()->json(['message' => 'Forbidden. Admin access required.'], 403);
        }

        $place = SafePlace::find($id);

        if (! $place) {
            return response()->json(['message' => 'Safe place not found.'], 404);
        }

        $validated = $request->validate([
            'name' => ['sometimes', 'string', 'max:255'],
            'category' => ['sometimes', 'string', 'max:100'],
            'description' => ['nullable', 'string'],
            'address' => ['sometimes', 'string', 'max:255'],
            'latitude' => ['sometimes', 'numeric', 'between:-90,90'],
            'longitude' => ['sometimes', 'numeric', 'between:-180,180'],
            'phone' => ['nullable', 'string', 'max:30'],
            'status' => ['sometimes', 'in:pending,approved,rejected'],
        ]);

        if (($validated['status'] ?? null) === 'approved') {
            $validated['approved_by'] = $request->user()->id;
        } elseif (isset($validated['status']) && $validated['status'] !== 'approved') {
            $validated['approved_by'] = null;
        }

        $place->update($validated);

        return response()->json([
            'message' => 'Safe place updated successfully.',
            'data' => $place->fresh('approver:id,name,role'),
        ]);
    }

    /**
     * Delete a safe place by ID (admin only).
     */
    public function destroy(Request $request, int $id): JsonResponse
    {
        if ($request->user()?->role !== 'admin') {
            return response()->json(['message' => 'Forbidden. Admin access required.'], 403);
        }

        $place = SafePlace::find($id);

        if (! $place) {
            return response()->json(['message' => 'Safe place not found.'], 404);
        }

        $place->delete();

        return response()->json([
            'message' => 'Safe place deleted successfully.',
        ]);
    }
}
