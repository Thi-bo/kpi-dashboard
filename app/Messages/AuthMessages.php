<?php

namespace App\Messages;

class AuthMessages
{
    private static array $messages = [
        'fr' => [
            'login.success'           => 'Connexion réussie.',
            'login.invalid_credentials' => 'Identifiants invalides. Veuillez vérifier votre email et votre mot de passe.',
            'login.failed'            => 'La connexion a échoué. Veuillez réessayer.',
            'token.invalid'           => 'Le token fourni est invalide.',
            'token.expired'           => 'Votre session a expiré. Veuillez vous reconnecter.',
            'token.missing'           => 'Token d\'authentification manquant.',
            'token.blacklisted'       => 'Ce token a été révoqué.',
            'logout.success'          => 'Déconnexion réussie.',
        ],
        'en' => [
            'login.success'           => 'Login successful.',
            'login.invalid_credentials' => 'Invalid credentials. Please check your email and password.',
            'login.failed'            => 'Login failed. Please try again.',
            'token.invalid'           => 'The provided token is invalid.',
            'token.expired'           => 'Your session has expired. Please log in again.',
            'token.missing'           => 'Authentication token missing.',
            'token.blacklisted'       => 'This token has been revoked.',
            'logout.success'          => 'Logout successful.',
        ],
    ];

    public static function get(string $key, string $lang = 'fr'): string
    {
        $lang = in_array($lang, ['fr', 'en']) ? $lang : 'fr';

        return self::$messages[$lang][$key] ?? self::$messages['fr'][$key] ?? $key;
    }
}
