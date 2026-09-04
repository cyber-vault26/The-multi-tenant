
<?php

namespace App\Http\Controllers\Api\V1\Modules\Accounting;

use App\Http\Controllers\Controller;
use App\Models\Modules\Accounting\AccountingMaster;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;

class AccountingMasterController extends Controller
{
    // GET /accounting/masters
    public function index(): JsonResponse
    {
        return response()->json([
            'status' => 'success',
            'data' => AccountingMaster::all(),
        ], 200);
    }

    // GET /accounting/masters/{id}
    public function show($id): JsonResponse
    {
        $master = AccountingMaster::findOrFail($id);

        return response()->json([
            'status' => 'success',
            'data' => $master,
        ], 200);
    }

    // POST /accounting/masters
    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
        ]);

        $master = AccountingMaster::create($validated);

        return response()->json([
            'status' => 'success',
            'message' => 'Master category created successfully.',
            'data' => $master,
        ], 201);
    }

    // PUT/PATCH /accounting/masters/{id}
    public function update(Request $request, $id): JsonResponse
    {
        $master = AccountingMaster::findOrFail($id);

        $validated = $request->validate([
            'name' => 'sometimes|required|string|max:255',
        ]);

        $master->update($validated);

        return response()->json([
            'status' => 'success',
            'message' => 'Master category updated successfully.',
            'data' => $master,
        ], 200);
    }

    // DELETE /accounting/masters/{id}
    public function destroy($id): JsonResponse
    {
        $master = AccountingMaster::findOrFail($id);
        $master->delete();

        return response()->json([
            'status' => 'success',
            'message' => 'Master category deleted successfully.',
        ], 200);
    }
}
