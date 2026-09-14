<?php

namespace App\Http\Controllers\Api\V1\Modules\Accounting;

use App\Http\Controllers\Controller;
use App\Models\Modules\Accounting\Ledger;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Validation\Rule;

class LedgerController extends Controller
{
    // GET /accounting/ledgers
    public function index(): JsonResponse
    {
        return response()->json([
            'status' => 'success',
            'data' => Ledger::all(),
        ], 200);
    }

    // GET /accounting/ledgers/{id}
    public function show($id): JsonResponse
    {
        $ledger = Ledger::findOrFail($id);

        return response()->json([
            'status' => 'success',
            'data' => $ledger,
        ], 200);
    }

    // POST /accounting/ledgers
    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'submain_id' => [
                'required',
                'integer',
                Rule::exists('accounting_submains', 'id')
                    ->where('organization_id', $request->user()->organization_id)
                    ->whereNull('deleted_at'),
            ],
        ]);

        $ledger = Ledger::create($validated);

        return response()->json([
            'status' => 'success',
            'message' => 'Ledger created successfully.',
            'data' => $ledger,
        ], 201);
    }

    // PUT/PATCH /accounting/ledgers/{id}
    public function update(Request $request, $id): JsonResponse
    {
        $ledger = Ledger::findOrFail($id);

        $validated = $request->validate([
            'name' => 'sometimes|required|string|max:255',
            'submain_id' => [
                'sometimes',
                'required',
                'integer',
                Rule::exists('accounting_submains', 'id')
                    ->where('organization_id', $request->user()->organization_id)
                    ->whereNull('deleted_at'),
            ],
        ]);

        $ledger->update($validated);

        return response()->json([
            'status' => 'success',
            'message' => 'Ledger updated successfully.',
            'data' => $ledger,
        ], 200);
    }

    // DELETE /accounting/ledgers/{id}
    public function destroy($id): JsonResponse
    {
        $ledger = Ledger::findOrFail($id);
        $ledger->delete();

        return response()->json([
            'status' => 'success',
            'message' => 'Ledger deleted successfully.',
        ], 200);
    }
}
