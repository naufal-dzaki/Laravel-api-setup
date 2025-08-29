<?php

namespace App\Http\Controllers\Auth;

use App\Actions\Auth\RegisterUser;
use App\Http\Requests\Auth\RegisterRequest;
use Illuminate\Http\JsonResponse;

class RegisterController
{
    /**
     * @group Auth
     * Register a new user
     *
     * @bodyParam name string required The user's name. Example: John Doe
     * @bodyParam email string required The user's email. Example: john@example.com
     * @bodyParam password string required Min 8 characters. Example: secret123
     * @bodyParam password_confirmation string required Must match password.
     *
     * @response status=200 scenario="success" {
     *   "message": "Registration successful.",
     *   "data": {
     *     "id": 1,
     *     "name": "John Doe",
     *     "email": "john@example.com"
     *   }
     * }
     */
    public function __invoke(RegisterRequest $request){
        $user = RegisterUser::run($request->validated());
        $token = $user->createToken('api')->plainTextToken;

        return response()->json([
            'message' => 'Registration Successful',
            'data' => [
                'user' => $user,
                'token' => $token,
            ]
        ], 201);
    }
}
