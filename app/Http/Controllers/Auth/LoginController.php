<?php

namespace App\Http\Controllers\Auth;

use App\Actions\Auth\LoginUser;
use App\Http\Requests\Auth\LoginRequest;
use Illuminate\Http\JsonResponse;

class LoginController
{
    /**
     * @group Auth
     * Login User
     *
     * Authenticates the user and returns a bearer token.
     *
     * @bodyParam email string required The user's email. Example: dzaki@example.com
     * @bodyParam password string required The user's password. Example: password123
     *
     * @response status=200 scenario="success" {
     *   "message": "Login successful.",
     *   "data": {
     *     "token": "1|zXtJya***************",
     *     "user": {
     *       "id": 3,
     *       "name": "Muhammad Naufal Dzaki adani",
     *       "email": "dzaki@example.com"
     *     }
     *   }
     * }
     *
     * @response status=401 scenario="failed" {
     *   "message": "Invalid credentials"
     * }
     */

    public function __invoke(LoginRequest $request): JsonResponse
    {
        $result = LoginUser::run($request->validated());

        if(!$result) {
            return response()->json(['message' => 'Invalid credentials'], 401);
        }

        return response()->json([
            'message' => 'Login Successful',
            'data' => $result
        ]);
    }
}
