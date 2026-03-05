<?php

namespace App\Http\Controllers;

use OpenApi\Attributes as OA;

#[OA\Info(
    title: 'KPI Dashboard API',
    version: '1.0.0',
    description: 'API backend pour le mini dashboard KPI basé sur REST Countries',
    contact: new OA\Contact(email: 'admin@kpi-dashboard.com'),
    license: new OA\License(name: 'MIT', url: 'https://opensource.org/licenses/MIT')
)]
#[OA\Server(url: L5_SWAGGER_CONST_HOST, description: 'Serveur API')]
#[OA\SecurityScheme(
    securityScheme: 'bearerAuth',
    type: 'http',
    scheme: 'bearer',
    bearerFormat: 'JWT',
    description: 'Entrez votre JWT token. Exemple: Bearer {token}'
)]
#[OA\Tag(name: 'Authentification', description: "Endpoints d'authentification JWT")]
#[OA\Tag(name: 'KPI', description: 'Endpoints de calcul et récupération des KPI')]
abstract class Controller
{
}
