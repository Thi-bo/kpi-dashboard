<?php

namespace App\Messages;

class GeneralMessages
{
    private static array $messages = [
        'fr' => [
            'error.production'    => 'Une erreur inattendue s\'est produite. Veuillez réessayer plus tard.',
            'error.unauthorized'  => 'Accès non autorisé.',
            'error.forbidden'     => 'Vous n\'avez pas les droits nécessaires pour effectuer cette action.',
            'error.not_found'     => 'La ressource demandée est introuvable.',
            'error.validation'    => 'Les données fournies sont invalides.',
            'error.server'        => 'Erreur interne du serveur.',
        ],
        'en' => [
            'error.production'    => 'An unexpected error occurred. Please try again later.',
            'error.unauthorized'  => 'Unauthorized access.',
            'error.forbidden'     => 'You do not have the required permissions to perform this action.',
            'error.not_found'     => 'The requested resource was not found.',
            'error.validation'    => 'The provided data is invalid.',
            'error.server'        => 'Internal server error.',
        ],
    ];

    public static function get(string $key, string $lang = 'fr'): string
    {
        $lang = in_array($lang, ['fr', 'en']) ? $lang : 'fr';

        return self::$messages[$lang][$key] ?? self::$messages['fr'][$key] ?? $key;
    }
}
