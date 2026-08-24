<?php

namespace App\Http\Controllers\Api\V1\Auth;

use App\Http\Controllers\Controller;
use App\Models\Organization;
use App\Models\Modules\Tourism\User; // Adjusted to your structure
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;

class AuthController extends Controller
{
    public function registerOrganization(Request $request)
    {
        // 1. Validation
        $validator = Validator::make($request->all(), [
            'company_name' => 'required|string|max:255',
            'company_email' => 'required|email|unique:organizations,email',
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|string|min:8|confirmed',
        ]);

        if ($validator->fails()) {
            return response()->json($validator->errors(), 422);
        }

        // 2. Database Transaction (Ensure both or none are created)
        try {
            return DB::transaction(function () use ($request) {
                
                // Create the Tenant (Organization)
                $org = Organization::create([
                    'title' => $request->company_name,
                    'email' => $request->company_email,
                ]);

                // Create the First Admin User for this Organization
                $user = User::create([
                    'organization_id' => $org->id,
                    'name' => $request->name,
                    'email' => $request->email,
                    'phone' => $request->phone ?? '', // handle phone from your SQL requirement
                    'password' => Hash::make($request->password),
                    'usertype' => 'Admin',
                    'status' => 'active'
                ]);

                return response()->json([
                    'message' => 'Organization and Admin account created successfully',
                    'organization' => $org,
                    'user' => $user
                ], 201);
            });
        } catch (\Exception $e) {
            return response()->json(['error' => 'Registration failed: ' . $e->getMessage()], 500);
        }
    }
}
