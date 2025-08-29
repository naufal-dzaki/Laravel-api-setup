<?php

namespace App\Http\Controllers\Auth;

use Illuminate\Http\JsonResponse;

class LogoutController
{
    /**
     * @group Auth
     * Logout User
     *
     * Revokes the user's access token and logs them out.
     *
     * @authenticated
     *
     * @response status=200 scenario="success" {
     *   "message": "Logout successful."
     * }
     */

    public function __invoke(): JsonResponse
    {
        auth()->user()->tokens()->delete();

        return response()->json(['message' => 'Logged out']);
    }
}
