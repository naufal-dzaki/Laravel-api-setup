<?php

namespace App\Http\Controllers\Profile;

use App\Http\Requests\Profile\UpdateProfileRequest;
use App\Actions\Profile\UpdateUserProfile;
use Illuminate\Http\JsonResponse;
use App\Http\Resources\UserResource;

class UpdateProfileController
{
    /**
     * @group Profile
     * Update Profile User
     *
     * @authenticated
     *
     * @bodyParam name string required The user's name. Example: Naufal Dzaki
     * @bodyParam phone_number string nullable The user's Phone Number. Example: 089511111111
     * @bodyParam address string nullable The user's address. Example: Jl. Pemuda Pancasila No. 01
     * @bodyParam profile_picture image Nullable Max 2048.
     *
     * @response status=200 scenario="success" {
     *   "message": "Profile updated successfully.",
     *   "data": {
     *      "id": 3,
     *      "name": "Muhammad Naufal Dzaki adani",
     *      "email": "dzaki@example.com",
     *      "profile_picture_url": "http://127.0.0.1:8000/storage/profile_pictures/WK620QI70ZsA1wnwDmh43DFxX4oKdagd7sPmEgmQ.png",
     *      "phone_number": "0895347303446",
     *      "address": "jln. granit nila 6.3 KBD",
     *      "created_at": "2025-07-20 13:44:33",
     *      "updated_at": "2025-07-20 15:46:15"
     *   }
     * }
     */

    public function __invoke(UpdateProfileRequest $request, UpdateUserProfile $action): JsonResponse
    {
        $action->handle($request->validated(), $request->user());

        return response()->json([
            'message' => 'Profile updated successfully.',
            'data' => new UserResource($request->user()),
        ]);
    }
}
