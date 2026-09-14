<?php

namespace App\Http\Controllers\Api\V1\Modules\Accounting;

use App\Http\Controllers\Controller;
use App\Models\Modules\Accounting\AccountingSubmain;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Validation\Rule;

class AccountingSubmainController extends Controller
{
    // GET /accounting/submains
    public function index(): JsonResponse
    {
        return response()->json([
            'status' => 'success',
            'data' => AccountingSubmain::all(),
        ], 200);
    }

    // GET /accounting/submains/{id}
    public function show($id): JsonResponse
    {
        $submain = AccountingSubmain::findOrFail($id);

        return response()->json([
            'status' => 'success',
            'data' => $submain,
        ], 200);
    }

    // POST /accounting/submains
    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'master_id' => [
                'required',
                'integer',
                Rule::exists('accounting_masters', 'id')
                    ->where('organization_id', $request->user()->organization_id)
                    ->whereNull('deleted_at'),
            ],
        ]);

        $submain = AccountingSubmain::create($validated);

        return response()->json([
            'status' => 'success',
            'message' => 'Submain created successfully.',
            'data' => $submain,
        ], 201);
    }

    // PUT/PATCH /accounting/submains/{id}
    public function update(Request $request, $id): JsonResponse
    {
        $submain = AccountingSubmain::findOrFail($id);

        $validated = $request->validate([
            'name' => 'sometimes|required|string|max:255',
            'master_id' => [
                'sometimes',
                'required',
                'integer',
                Rule::exists('accounting_masters', 'id')
                    ->where('organization_id', $request->user()->organization_id)
                    ->whereNull('deleted_at'),
            ],
        ]);

        $submain->update($validated);

        return response()->json([
            'status' => 'success',
            'message' => 'Submain updated successfully.',
            'data' => $submain,
        ], 200);
    }

    // DELETE /accounting/submains/{id}
    public function destroy($id): JsonResponse
    {
        $submain = AccountingSubmain::findOrFail($id);
        $submain->delete();

        return response()->json([
            'status' => 'success',
            'message' => 'Submain deleted successfully.',
        ], 200);
    }
}
