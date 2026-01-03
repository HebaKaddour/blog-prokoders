<?php

namespace App\Http\Controllers\Api\V1;

use Illuminate\Http\Request;
use App\Services\V1\AuthService;
use App\Http\Controllers\Controller;
use App\Http\Requests\V1\AuthRequest;

class AuthController extends Controller
{
    protected $authService;

    public function __construct(AuthService $authService)
    {
        $this->authService = $authService;
    }

    public function login(AuthRequest $request){
    $credentials = $request->only(['email', 'password']);
    $result = $this->authService->login($credentials);
    if (!$result) {
        return self::error('بيانات تسجيل الدخول غير صحيحة', 401);
    }
   return self::success($result, 'تم تسجيل الدخول بنجاح', 200);

    }
}
