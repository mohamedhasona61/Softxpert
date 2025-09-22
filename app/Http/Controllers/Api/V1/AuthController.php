<?php

namespace App\Http\Controllers\Api\V1;

use Illuminate\Http\Request;
use App\Services\AuthService;
use App\Traits\ApiResponseTrait;
use App\Http\Requests\LoginRequest;
use App\Http\Resources\UserResource;
use App\Http\Controllers\Controller;

class AuthController extends Controller
{
    use ApiResponseTrait;

    protected AuthService $authService;

    public function __construct(AuthService $authService)
    {
        $this->authService = $authService;
    }
    public function login(LoginRequest $request)
    {
        try {
            $result = $this->authService->login($request->validated());
            return $this->success([
                'token' => $result['token'],
                'user'  => new UserResource($result['user']),
            ], 'Login successful');
        } catch (\Exception $e) {
            return $this->error('Login failed', 401, [$e->getMessage()]);
        }
    }
    public function logout(Request $request)
    {
        $this->authService->logout($request->user());
        return $this->success([], 'Logged out successfully');
    }
}
