<?php

namespace App\Http\Controllers;

use App\Helpers\ApiResponseHelper;
use App\Services\KpiService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use OpenApi\Attributes as OA;

class KpiController extends Controller
{
    public function __construct(
        private readonly KpiService $kpiService,
    ) {}

    #[OA\Get(
        path: '/api/kpi',
        summary: 'Récupérer les KPI calculés depuis REST Countries',
        description: "Retourne les indicateurs clés de performance basés sur les données de l'API REST Countries. Endpoint sécurisé par JWT.",
        security: [['bearerAuth' => []]],
        tags: ['KPI'],
        parameters: [
            new OA\Parameter(
                name: 'lang',
                in: 'query',
                description: 'Langue des messages de retour (fr ou en)',
                required: false,
                schema: new OA\Schema(type: 'string', enum: ['fr', 'en'], default: 'fr')
            ),
        ],
        responses: [
            new OA\Response(
                response: 200,
                description: 'KPI récupérés avec succès',
                content: new OA\JsonContent(
                    properties: [
                        new OA\Property(property: 'status_code', type: 'integer', example: 200),
                        new OA\Property(property: 'success', type: 'boolean', example: true),
                        new OA\Property(property: 'message', type: 'string', example: 'Les KPI ont été récupérés avec succès.'),
                        new OA\Property(
                            property: 'data',
                            type: 'object',
                            properties: [
                                new OA\Property(property: 'total_countries', type: 'integer', example: 195, description: 'Nombre total de pays'),
                                new OA\Property(property: 'total_continents', type: 'integer', example: 6, description: 'Nombre total de continents distincts'),
                                new OA\Property(
                                    property: 'continents',
                                    type: 'array',
                                    items: new OA\Items(type: 'string'),
                                    example: ['Africa', 'Americas', 'Asia', 'Europe', 'Oceania', 'Antarctic']
                                ),
                                new OA\Property(property: 'total_population', type: 'integer', example: 7900000000, description: 'Population totale cumulée'),
                                new OA\Property(property: 'average_population', type: 'integer', example: 40512820, description: 'Population moyenne par pays'),
                                new OA\Property(
                                    property: 'most_populous_country',
                                    type: 'object',
                                    description: 'Pays le plus peuplé',
                                    properties: [
                                        new OA\Property(property: 'name', type: 'string', example: 'India'),
                                        new OA\Property(property: 'population', type: 'integer', example: 1380004385),
                                        new OA\Property(property: 'flag', type: 'string', example: '🇮🇳'),
                                        new OA\Property(property: 'region', type: 'string', example: 'Asia'),
                                    ]
                                ),
                                new OA\Property(property: 'computed_at', type: 'string', format: 'date-time', example: '2026-03-04T10:00:00+00:00'),
                            ]
                        ),
                    ]
                )
            ),
            new OA\Response(
                response: 401,
                description: 'Token JWT manquant ou invalide',
                content: new OA\JsonContent(
                    properties: [
                        new OA\Property(property: 'status_code', type: 'integer', example: 401),
                        new OA\Property(property: 'success', type: 'boolean', example: false),
                        new OA\Property(property: 'message', type: 'string', example: "Token d'authentification manquant."),
                        new OA\Property(property: 'data', nullable: true),
                    ]
                )
            ),
            new OA\Response(
                response: 503,
                description: 'API REST Countries indisponible',
                content: new OA\JsonContent(
                    properties: [
                        new OA\Property(property: 'status_code', type: 'integer', example: 503),
                        new OA\Property(property: 'success', type: 'boolean', example: false),
                        new OA\Property(property: 'message', type: 'string', example: "L'API REST Countries est temporairement indisponible."),
                        new OA\Property(property: 'data', nullable: true),
                    ]
                )
            ),
        ]
    )]
    public function index(Request $request): JsonResponse
    {
        $lang = $request->query('lang', 'fr');

        $response = $this->kpiService->getKpi($lang);

        return ApiResponseHelper::apiResponse(
            $response['status'],
            $response['data'],
            $response['message'],
            $response['success'],
            $lang
        );
    }
}
