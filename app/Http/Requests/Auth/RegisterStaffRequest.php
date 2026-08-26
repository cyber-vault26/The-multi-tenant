<?php

namespace App\Http\Requests\Auth;

use Illuminate\Foundation\Http\FormRequest;

class RegisterStaffRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true; // route-level middleware already enforces auth
    }

    public function rules(): array
    {
        return [
            'name'      => 'required|string|max:255',
            'phone'     => 'nullable|string|max:20',
            'email'     => 'required|email|unique:users,email',
            'password'  => 'required|min:8|confirmed',
            'user_type' => 'required|in:staff,Manager,accountant,Admin',
        ];
    }
}
