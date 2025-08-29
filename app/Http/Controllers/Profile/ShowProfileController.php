<?php

namespace App\Http\Controllers\Profile;

use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use App\Http\Resources\UserResource;

class ShowProfileController
{
    /**
     * @group Profile
     * Get Authenticated User Profile
     *
     * Returns the currently authenticated user's profile data.
     *
     * @authenticated
     *
     * @response status=200 scenario="success" {
     *   "message": "Profile fetched successfully.",
     *   "data": {
     *      "id": 3,
     *      "name": "Muhammad Naufal Dzaki adani",
     *      "email": "dzaki@example.com",
     *      "profile_picture_url": "http://127.0.0.1:8000/storage/profile_pictures/example.png",
     *      "phone_number": "0895347303446",
     *      "address": "jln. granit nila 6.3 KBD",
     *      "created_at": "2025-07-20 13:44:33",
     *      "updated_at": "2025-07-20 15:46:15"
     *   }
     * }
     */

    public function __invoke(Request $request): JsonResponse
    {
        return response()->json([
            'message' => 'User profile fetched successfully.',
            'data' => new UserResource($request->user())
        ]);
    }
}
