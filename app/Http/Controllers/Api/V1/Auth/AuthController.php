
<?php

namespace App\Http\Controllers\Api\V1\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\RegisterRequest;
use App\Http\Requests\Auth\RegisterStaffRequest;
use App\Http\Requests\Auth\LoginRequest;
use App\Http\Requests\Auth\ForgotPasswordRequest;
use App\Http\Requests\Auth\ResetPasswordRequest;
use App\Models\Organization;
use App\Models\User;
use App\Models\Modules\Accounting\AccountingMaster;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Password;

class AuthController extends Controller
{
    /**
     * Register a new Organization and its first Admin User.
     * Also seeds default accounting categories.
     */
    public function register(RegisterRequest $request): JsonResponse
    {
        try {
            return DB::transaction(function () use ($request) {
                $org = Organization::create([
                    'title'   => $request->company_name,
                    'email'   => $request->company_email,
                    'phone'   => $request->phone ?? null,
                    'address' => $request->address ?? null,
                ]);

                $user = User::create([
                    'organization_id' => $org->id,
                    'name'            => $request->name,
                    'phone'           => $request->phone,
                    'email'           => $request->email,
                    'password'        => Hash::make($request->password),
                    'usertype'        => 'Admin',
                    'status'          => 'active',
                ]);

                $defaultMasters = ['Assets', 'Liabilities', 'Equity', 'Revenue', 'Expenses'];
                foreach ($defaultMasters as $masterName) {
                    AccountingMaster::create([
                        'organization_id' => $org->id,
                        'name'            => $masterName,
                    ]);
                }

                return response()->json([
                    'status' => 'success',
                    'message' => 'Organization registered successfully. Please log in to continue.',
                    'data' => [
                        'id'     => $user->id,
                        'name'   => $user->name,
                        'email'  => $user->email,
                        'phone'  => $user->phone,
                        'user_type' => $user->usertype,
                        'status' => $user->status,
                    ],
                ], 201);
            });
        } catch (\Exception $e) {
            return response()->json([
                'status' => 'error',
                'message' => 'Something went wrong. Please try again later.',
            ], 500);
        }
    }

    /**
     * Register a new staff user under the logged-in admin's own organization.
     * organization_id is always taken from the authenticated user's token,
     * never from the request body, so one tenant can never create users
     * inside another tenant.
     */
    public function registerStaff(RegisterStaffRequest $request): JsonResponse
    {
        $user = User::create([
            'organization_id' => auth('api')->user()->organization_id,
            'name'            => $request->name,
            'phone'           => $request->phone,
            'email'           => $request->email,
            'password'        => Hash::make($request->password),
            'usertype'        => $request->user_type,
            'status'          => 'active',
        ]);

        return response()->json([
            'status' => 'success',
            'message' => 'Staff account registered successfully.',
            'data' => [
                'id'     => $user->id,
                'name'   => $user->name,
                'email'  => $user->email,
                'phone'  => $user->phone,
                'user_type' => $user->usertype,
                'status' => $user->status,
            ],
        ], 201);
    }

    /**
     * Authenticate user and return JWT token.
     */
    public function login(LoginRequest $request): JsonResponse
    {
        $credentials = $request->validated();

        if (!$token = auth('api')->attempt($credentials)) {
            return response()->json([
                'status'  => 'error',
                'message' => 'Invalid email or password'
            ], 401);
        }

        $user = auth('api')->user();

        return response()->json([
            'status' => 'success',
            'message' => 'Login successful.',
            'data' => [
                'access_token' => $token,
                'token_type' => 'bearer',
                'expires_in' => auth('api')->factory()->getTTL() * 60,
                'user' => [
                    'id' => $user->id,
                    'name' => $user->name,
                    'email' => $user->email,
                    'organization_id' => $user->organization_id,
                    'role' => $user->usertype,
                ],
            ],
        ], 200);
    }

    /**
     * Send password reset link.
     */
    public function forgotPassword(ForgotPasswordRequest $request): JsonResponse
    {
        $status = Password::broker()->sendResetLink($request->validated());

        return $status === Password::RESET_LINK_SENT
            ? response()->json(['message' => 'Reset link sent to your email.'])
            : response()->json(['error' => 'Unable to send reset link.'], 400);
    }

    /**
     * Reset the user's password.
     */
    public function resetPassword(ResetPasswordRequest $request): JsonResponse
    {
        $status = Password::broker()->reset(
            $request->validated(),
            function ($user, $password) {
                $user->password = Hash::make($password);
                $user->save();
            }
        );

        return $status === Password::PASSWORD_RESET
            ? response()->json(['message' => 'Password reset successfully.'])
            : response()->json(['error' => 'Unable to reset password.'], 400);
    }

    /**
     * Return JWT token response.
     */
    protected function respondWithToken(string $token): JsonResponse
    {
        return response()->json([
            'access_token' => $token,
            'token_type'   => 'bearer',
            'expires_in'   => auth('api')->factory()->getTTL() * 60,
        ]);
    }
}
