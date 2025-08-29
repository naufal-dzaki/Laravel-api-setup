<?php

namespace App\Http\Requests\Auth;

use Illuminate\Foundation\Http\FormRequest;

class RegisterRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    // public function authorize(): bool
    // {
    //     return false;
    // }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'name' => 'required|string|max:100',
            'email' => 'required|email|unique:users',
            'password' => 'required|min:8|confirmed'
        ];
    }

     /**
     * Get the body parameters for the request (for Scribe).
     *
     * @return array<string, array>
     */
    public function bodyParameters(): array
    {
        return [
            'name' => [
                'description' => 'The user\'s full name.',
                'example' => 'Naufal Dzaki'
            ],
            'email' => [
                'description' => 'The user\'s email address.',
                'example' => 'dzaki@example.com'
            ],
            'password' => [
                'description' => 'The user\'s password.',
                'example' => 'password123'
            ],
            'password_confirmation' => [
                'description' => 'Password confirmation. Must match password.',
                'example' => 'password123'
            ],
        ];
    }
}
