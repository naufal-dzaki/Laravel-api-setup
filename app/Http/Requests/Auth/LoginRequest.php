<?php

namespace App\Http\Requests\Auth;

use Illuminate\Foundation\Http\FormRequest;

class LoginRequest extends FormRequest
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
            'email' => 'required|email',
            'password' => 'required|string'
        ];
    }

    public function bodyParameters(): array
    {
        return [
            'email' => [
                'description' => 'Registered email address.',
                'example' => 'dzaki@example.com'
            ],
            'password' => [
                'description' => 'The user\'s password.',
                'example' => 'password123'
            ],
        ];
    }
}
