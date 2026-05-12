<?php

namespace App\Service;

use App\Repository\UserRepository;
use Illuminate\Support\Facades\Hash;

class AuthService
{
    private UserRepository $userRepository;

    public function __construct(UserRepository $userRepository)
    {
        $this->userRepository = $userRepository;
    }

    public function login(array $payload)
    {
        $user = $this->userRepository->findByField('email', $payload['email']);

        if (!$user) {
            return [
                'status' => false,
                'message' => __('User not found'),
            ];
        }

        if (!Hash::check($payload['password'], $user->password)) {
            return [
                'status' => false,
                'message' => __('Invalid credentials'),
            ];
        }

        $token = $user->createToken('auth-token')->plainTextToken;

        $cookies = cookie(
            name: 'XXSRF-TOKEN',
            value: $token,
            minutes: 60 * 24 * 7
        );

        return  response()->json([
            'status' => true,
            'message' => __('Login successful'),
            'user' => $user,
            'access_token' => $token,
        ], 200)->cookie($cookies);
    }
    public function register($payload) {}
}
