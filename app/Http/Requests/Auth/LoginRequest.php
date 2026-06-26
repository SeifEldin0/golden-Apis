<?php

namespace App\Http\Requests\Auth;

use App\Models\User;
use Illuminate\Auth\Events\Lockout;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\ValidationException;

class LoginRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [

            'username' => [
                'nullable',
                'string'
            ],

            'email' => [
                'nullable',
                'email'
            ],

            'password' => [
                'required'
            ]
        ];
    }

    public function authenticate(): User
    {
        $username = trim((string) ($this->input('username') ?? $this->input('email')));
        $password = (string) $this->input('password');

        if ($username === '') {
            throw ValidationException::withMessages([
                'username' => __('The username or email field is required.'),
            ]);
        }

        $attempts = [
            'email' => $username,
            'name' => $username,
        ];

        if (filter_var($username, FILTER_VALIDATE_EMAIL)) {
            $attempts = ['email' => $username];
        }

        foreach ($attempts as $field => $value) {
            if (Auth::attempt([
                $field => $value,
                'password' => $password,
            ], $this->boolean('remember'))) {
                return $this->user();
            }
        }

        event(new Lockout($this));

        throw ValidationException::withMessages([
            'username' => __('auth.failed'),
        ]);
    }
}