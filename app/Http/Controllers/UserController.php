<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use App\Http\Resources\UserResource;
use App\Services\UserService;

class UserController extends Controller
{
    protected $userService;

    public function __construct(UserService $userService)
    {
        $this->userService = $userService;
    }

    /**
     * ユーザー情報取得
     * 
     * @param Request $request
     * @return JsonResponse
     */
    public function index(Request $request)
    {
        $users = $this->userService->getAllUsers();
        return UserResource::collection($users);
    }
}
