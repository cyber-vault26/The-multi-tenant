<?php

namespace App\Http\Controllers\Api\V1\Modules\Accounting;

use App\Http\Controllers\Controller;
use App\Models\Modules\Accounting\AccountingSubmain;
use Illuminate\Http\Request;

class AccountingSubmainController extends Controller
{
    public function index() {
        return response()->json(['status' => 'success', 'data' => AccountingSubmain::all()]);
    }

    public function store(Request $request) {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'master_id' => 'required|integer'
        ]);

        $submain = AccountingSubmain::create($validated);
        return response()->json(['status' => 'success', 'data' => $submain], 201);
    }
}
