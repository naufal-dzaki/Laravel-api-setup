<?php
namespace App\Actions\Auth;

use App\Models\User;

class RegisterUser
{
    public static function run(array $data): User
    {
        $data['password'] = bcrypt($data['password']);
        return User::create($data);
    }
}

