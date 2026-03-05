<?php

namespace App\Http\Controllers\Auth;

use App\Helpers\ApiResponseHelper;
use App\Http\Controllers\Controller;
use App\Services\Auth\AuthService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use OpenApi\Attributes as OA;

class AuthController extends Controller
{
    public function __construct(
        private readonly AuthService $authService,
    ) {}

    #[OA\Post(
        path: '/api/auth/login',
        summary: 'Connexion et obtention du token JWT',
        description: "Authentifie l'utilisateur avec email et mot de passe, retourne un token JWT.",
        tags: ['Authentification'],
        parameters: [
            new OA\Parameter(
                name: 'lang',
                in: 'query',
                description: 'Langue des messages de retour (fr ou en)',
                required: false,
                schema: new OA\Schema(type: 'string', enum: ['fr', 'en'], default: 'fr')
            ),
        ],
        requestBody: new OA\RequestBody(
            required: true,
            content: new OA\JsonContent(
                required: ['email', 'password'],
                properties: [
                    new OA\Property(property: 'email', type: 'string', format: 'email', example: 'admin@kpi-dashboard.com'),
                    new OA\Property(property: 'password', type: 'string', format: 'password', example: 'admin123'),
                ]
            )
        ),
        responses: [
            new OA\Response(
                response: 200,
                description: 'Connexion réussie',
                content: new OA\JsonContent(
                    properties: [
                        new OA\Property(property: 'status_code', type: 'integer', example: 200),
                        new OA\Property(property: 'success', type: 'boolean', example: true),
                        new OA\Property(property: 'message', type: 'string', example: 'Connexion réussie.'),
                        new OA\Property(
                            property: 'data',
                            type: 'object',
                            properties: [
                                new OA\Property(property: 'access_token', type: 'string', example: 'eyJ0eXAiOiJKV1QiLCJhbGciOiJIUzI1NiJ9...'),
                                new OA\Property(property: 'token_type', type: 'string', example: 'bearer'),
                                new OA\Property(property: 'expires_in', type: 'integer', example: 3600),
                                new OA\Property(
                                    property: 'user',
                                    type: 'object',
                                    properties: [
                                        new OA\Property(property: 'uuid', type: 'string', example: '550e8400-e29b-41d4-a716-446655440000'),
                                        new OA\Property(property: 'name', type: 'string', example: 'Admin'),
                                        new OA\Property(property: 'email', type: 'string', example: 'admin@kpi-dashboard.com'),
                                    ]
                                ),
                            ]
                        ),
                    ]
                )
            ),
            new OA\Response(
                response: 401,
                description: 'Identifiants invalides',
                content: new OA\JsonContent(
                    properties: [
                        new OA\Property(property: 'status_code', type: 'integer', example: 401),
                        new OA\Property(property: 'success', type: 'boolean', example: false),
                        new OA\Property(property: 'message', type: 'string', example: 'Identifiants invalides.'),
                        new OA\Property(property: 'data', nullable: true),
                    ]
                )
            ),
            new OA\Response(
                response: 422,
                description: 'Données de validation invalides',
                content: new OA\JsonContent(
                    properties: [
                        new OA\Property(property: 'status_code', type: 'integer', example: 422),
                        new OA\Property(property: 'success', type: 'boolean', example: false),
                        new OA\Property(property: 'message', type: 'string', example: 'Les données fournies sont invalides.'),
                        new OA\Property(property: 'data', type: 'object'),
                    ]
                )
            ),
        ]
    )]
    public function login(Request $request): JsonResponse
    {
        $lang = $request->query('lang', 'fr');
        $data = $request->only(['email', 'password']);

        $response = $this->authService->login($data, $lang);

        return ApiResponseHelper::apiResponse(
            $response['status'],
            $response['data'],
            $response['message'],
            $response['success'],
            $lang
        );
    }
}
