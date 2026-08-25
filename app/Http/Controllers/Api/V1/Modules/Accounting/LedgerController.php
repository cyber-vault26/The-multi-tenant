<?php

namespace App\Http\Controllers\Api\V1\Modules\Accounting;

use App\Http\Controllers\Controller;
use App\Models\Modules\Accounting\Ledger;
use Illuminate\Http\Request;

class LedgerController extends Controller
{
    public function index()
    {
        return response()->json([
            'status' => 'success',
            'data' => Ledger::all()
        ]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'submain_id' => 'required|integer'
        ]);

        // organization_id is handled by your HasAuditColumns trait
        $ledger = Ledger::create($validated);

        return response()->json([
            'status' => 'success',
            'data' => $ledger
        ], 201);
    }
}
