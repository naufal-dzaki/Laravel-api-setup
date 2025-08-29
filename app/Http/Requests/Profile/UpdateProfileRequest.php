<?php

namespace App\Http\Requests\Profile;

use Illuminate\Foundation\Http\FormRequest;

class UpdateProfileRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'name' => 'required|string',
            'phone_number' => 'nullable|string',
            'address' => 'nullable|string',
            'profile_picture' => 'nullable|image|max:2048'
        ];
    }

        /**
     * Scribe: define body parameters for API docs.
     *
     * @return array<string, array>
     */
    public function bodyParameters(): array
    {
        return [
            'name' => [
                'description' => 'The user\'s full name.',
                'example' => 'Naufal Dzaki',
            ],
            'phone_number' => [
                'description' => 'The user\'s phone number.',
                'example' => '089511111111',
            ],
            'address' => [
                'description' => 'The user\'s home address.',
                'example' => 'Jl. Pemuda Pancasila No. 01',
            ],
            'profile_picture' => [
                'description' => 'Optional image file for the user\'s profile picture. Max size: 2MB.',
                'example' => null,
            ],
        ];
    }
}
