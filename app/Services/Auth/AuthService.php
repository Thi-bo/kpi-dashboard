<?php

namespace App\Services\Auth;

use App\Messages\AuthMessages;
use App\Messages\GeneralMessages;
use App\Repositories\UserRepository;
use App\Validators\Auth\LoginValidator;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;
use Tymon\JWTAuth\Facades\JWTAuth;

class AuthService
{
    public function __construct(
        private readonly UserRepository $userRepository,
        private readonly LoginValidator $loginValidator,
    ) {}

    public function login(array $data, string $lang = 'fr'): array
    {
        try {
            $this->loginValidator->validate($data, $lang);

            $user = $this->userRepository->findByEmail($data['email']);

            if (!$user || !Hash::check($data['password'], $user->password)) {
                return [
                    'status'  => 401,
                    'success' => false,
                    'data'    => null,
                    'message' => AuthMessages::get('login.invalid_credentials', $lang),
                ];
            }

            $token = JWTAuth::fromUser($user);

            return [
                'status'  => 200,
                'success' => true,
                'data'    => [
                    'access_token' => $token,
                    'token_type'   => 'bearer',
                    'expires_in'   => config('jwt.ttl') * 60,
                    'user'         => [
                        'uuid'  => $user->uuid,
                        'name'  => $user->name,
                        'email' => $user->email,
                    ],
                ],
                'message' => AuthMessages::get('login.success', $lang),
            ];
        } catch (ValidationException $e) {
            return [
                'status'  => 422,
                'success' => false,
                'data'    => ['errors' => $e->errors()],
                'message' => GeneralMessages::get('error.validation', $lang),
            ];
        } catch (\Throwable $e) {
            \Illuminate\Support\Facades\Log::error('AuthService::login - Erreur', [
                'message' => $e->getMessage(),
                'file'    => $e->getFile(),
                'line'    => $e->getLine(),
            ]);

            return [
                'status'  => 500,
                'success' => false,
                'data'    => null,
                'message' => GeneralMessages::get('error.production', $lang),
            ];
        }
    }
}
