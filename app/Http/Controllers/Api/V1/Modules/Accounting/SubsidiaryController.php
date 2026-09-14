<?php

namespace App\Http\Controllers\Api\V1\Modules\Accounting;

use App\Http\Controllers\Controller;
use App\Models\Modules\Accounting\Subsidiary;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Validation\Rule;

class SubsidiaryController extends Controller
{
    // GET /accounting/subsidiaries
    public function index(): JsonResponse
    {
        return response()->json([
            'status' => 'success',
            'data' => Subsidiary::all(),
        ], 200);
    }

    // GET /accounting/subsidiaries/{id}
    public function show($id): JsonResponse
    {
        $subsidiary = Subsidiary::findOrFail($id);

        return response()->json([
            'status' => 'success',
            'data' => $subsidiary,
        ], 200);
    }

    // POST /accounting/subsidiaries
    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'ledger_id' => [
                'required',
                'integer',
                Rule::exists('ledgers', 'id')
                    ->where('organization_id', $request->user()->organization_id)
                    ->whereNull('deleted_at'),
            ],
            'type' => 'required|in:asset,liability,equity,revenue,expense',
        ]);

        $subsidiary = Subsidiary::create($validated);

        return response()->json([
            'status' => 'success',
            'message' => 'Subsidiary created successfully.',
            'data' => $subsidiary,
        ], 201);
    }

    // PUT/PATCH /accounting/subsidiaries/{id}
    public function update(Request $request, $id): JsonResponse
    {
        $subsidiary = Subsidiary::findOrFail($id);

        $validated = $request->validate([
            'name' => 'sometimes|required|string|max:255',
            'ledger_id' => [
                'sometimes',
                'required',
                'integer',
                Rule::exists('ledgers', 'id')
                    ->where('organization_id', $request->user()->organization_id)
                    ->whereNull('deleted_at'),
            ],
            'type' => 'sometimes|required|in:asset,liability,equity,revenue,expense',
        ]);

        $subsidiary->update($validated);

        return response()->json([
            'status' => 'success',
            'message' => 'Subsidiary updated successfully.',
            'data' => $subsidiary,
        ], 200);
    }

    // DELETE /accounting/subsidiaries/{id}
    public function destroy($id): JsonResponse
    {
        $subsidiary = Subsidiary::findOrFail($id);
        $subsidiary->delete();

        return response()->json([
            'status' => 'success',
            'message' => 'Subsidiary deleted successfully.',
        ], 200);
    }
}
