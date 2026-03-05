<?php

namespace App\Validators\Auth;

use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\ValidationException;

class LoginValidator
{
    public function validate(array $data, string $lang = 'fr'): void
    {
        $rules = [
            'email'    => 'required|string|email',
            'password' => 'required|string|min:6',
        ];

        $messages = [
            'fr' => [
                'email.required'    => 'L\'adresse email est obligatoire.',
                'email.string'      => 'L\'adresse email doit être une chaîne de caractères.',
                'email.email'       => 'L\'adresse email doit être valide.',
                'password.required' => 'Le mot de passe est obligatoire.',
                'password.string'   => 'Le mot de passe doit être une chaîne de caractères.',
                'password.min'      => 'Le mot de passe doit contenir au moins :min caractères.',
            ],
            'en' => [
                'email.required'    => 'The email address is required.',
                'email.string'      => 'The email address must be a string.',
                'email.email'       => 'The email address must be valid.',
                'password.required' => 'The password is required.',
                'password.string'   => 'The password must be a string.',
                'password.min'      => 'The password must be at least :min characters.',
            ],
        ];

        $lang = in_array($lang, ['fr', 'en']) ? $lang : 'fr';

        $validator = Validator::make($data, $rules, $messages[$lang])
            ->stopOnFirstFailure();

        if ($validator->fails()) {
            throw new ValidationException($validator);
        }
    }
}
