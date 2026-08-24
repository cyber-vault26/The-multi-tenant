<?php

namespace App\Http\Controllers\Api\V1\Modules\Accounting;

use App\Http\Controllers\Controller;
use App\Models\Modules\Accounting\Transaction;
use Illuminate\Http\Request;

class TransactionController extends Controller {
    
    public function index() {
        // Because of the Global Scope, this ONLY returns 
        // records for the logged-in user's organization.
        return response()->json(Transaction::with(['debitAccount', 'creditAccount'])->get());
    }

    public function store(Request $request) {
        // organization_id and created_by are handled automatically by the Trait
        $transaction = Transaction::create($request->all());
        return response()->json($transaction, 201);
    }

    public function destroy($id) {
        $transaction = Transaction::findOrFail($id);
        $transaction->delete(); // Automatically sets deleted_by via Trait
        return response()->json(['message' => 'Transaction soft-deleted']);
    }
}
