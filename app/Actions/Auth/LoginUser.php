<?php
namespace App\Actions\Auth;

use Illuminate\Support\Facades\Auth;

class LoginUser
{
    public static function run(array $credentials): ?array
    {
        if(!Auth::attempt($credentials)) {
            return null;
        }

        $user = Auth::user();
        return [
            'user' => $user,
            'token' => $user->createToken('api')->plainTextToken,
        ];
    }
}