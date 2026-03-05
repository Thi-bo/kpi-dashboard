<?php

namespace App\Messages;

class KpiMessages
{
    private static array $messages = [
        'fr' => [
            'fetch.success'       => 'Les KPI ont été récupérés avec succès.',
            'fetch.failed'        => 'Impossible de récupérer les données des pays. Veuillez réessayer.',
            'fetch.api_error'     => 'L\'API REST Countries est temporairement indisponible.',
            'fetch.empty'         => 'Aucune donnée de pays n\'a été retournée par l\'API.',
        ],
        'en' => [
            'fetch.success'       => 'KPIs retrieved successfully.',
            'fetch.failed'        => 'Unable to retrieve country data. Please try again.',
            'fetch.api_error'     => 'The REST Countries API is temporarily unavailable.',
            'fetch.empty'         => 'No country data was returned by the API.',
        ],
    ];

    public static function get(string $key, string $lang = 'fr'): string
    {
        $lang = in_array($lang, ['fr', 'en']) ? $lang : 'fr';

        return self::$messages[$lang][$key] ?? self::$messages['fr'][$key] ?? $key;
    }
}
