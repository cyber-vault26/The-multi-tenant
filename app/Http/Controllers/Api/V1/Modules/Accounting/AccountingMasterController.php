<?php

namespace App\Http\Controllers\Api\V1\Modules\Accounting;

use App\Http\Controllers\Controller;
use App\Models\Modules\Accounting\AccountingMaster;
use Illuminate\Http\Request;

class AccountingMasterController extends Controller
{
    public function index()
    {
        return response()->json([
            'status' => 'success',
            'data'   => AccountingMaster::all(),
        ]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
        ]);

        $master = AccountingMaster::create($validated);

        return response()->json([
            'status' => 'success',
            'data'   => $master,
        ], 201);
    }
}
