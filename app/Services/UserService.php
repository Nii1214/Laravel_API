<?php

namespace App\Services;

use App\Models\User;

class UserService
{
    // ユーザー一覧
    public function getAllUsers()
    {
        return User::select(
            'id',
            'name',
            'email',
            'user_status',
            'role'
        )->get();
    }
}
