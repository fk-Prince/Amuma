<?php

namespace App\Http\Controllers;

use App\Http\Requests\Auth\SigninRequest;
use App\Http\Requests\Auth\SignupRequest;
use App\Service\AuthService;


class AuthController extends Controller
{
    private AuthService $authService;

    public function __construct(AuthService $authService)
    {
        $this->authService = $authService;
    }

    /**
     * user login params<email,password>
     */
    public function login(SigninRequest $request)
    {
        $payload = $request->validated();

        return $this->authService->login($payload);
    }

    /**
     * user register todo 
     */
    public function register(SignupRequest $request) {}
}
