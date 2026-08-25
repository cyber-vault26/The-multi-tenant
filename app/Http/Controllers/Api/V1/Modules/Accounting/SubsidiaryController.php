<?php

namespace App\Http\Controllers\Api\V1\Modules\Accounting;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class SubsidiaryController extends Controller
{
    /**
     * Display a listing of subsidiaries.
     */
    public function index()
    {
        return response()->json([
            'message' => 'Subsidiaries retrieved successfully',
            'data' => [],
        ]);
    }

    /**
     * Store a newly created subsidiary.
     */
    public function store(Request $request)
    {
        return response()->json([
            'message' => 'Subsidiary store endpoint reached',
            'data' => $request->all(),
        ], 201);
    }
}