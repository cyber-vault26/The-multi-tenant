<?php

namespace App\Http\Controllers\Api\V1\Modules\Accounting;

use App\Http\Controllers\Controller;
use App\Models\Modules\Accounting\Subsidiary;
use Illuminate\Http\Request;

class SubsidiaryController extends Controller
{
    public function index()
    {
        return response()->json([
            'status' => 'success',
            'data'   => Subsidiary::all(),
        ]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name'      => 'required|string|max:255',
            'ledger_id' => 'required|exists:ledgers,id',
            'type'      => 'required|in:supplier,customer,staff,stock,asset,others,saving,loan',
        ]);

        $subsidiary = Subsidiary::create($validated);

        return response()->json([
            'status' => 'success',
            'data'   => $subsidiary,
        ], 201);
    }
}
