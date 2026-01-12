<?php

return [
    /*
    |--------------------------------------------------------------------------
    | Authentication Language Lines
    |--------------------------------------------------------------------------
    |
    | The following language lines are used during authentication for various
    | messages that we need to display to the user. You are free to modify
    | these language lines according to your application's requirements.
    |
    */

    'failed' => 'Nalog sa ovom email adresom ne postoji ili je lozinka netačna.',
    'password' => 'Lozinka je netačna.',
    'throttle' => 'Previše pokušaja prijave. Pokušajte ponovo za :seconds sekundi.',

    // Custom messages for Filament
    'email' => 'Nalog sa ovom email adresom ne postoji.',
    'invalid_credentials' => 'Email adresa ili lozinka su netačni.',
    'user_not_found' => 'Korisnik nije pronađen.',
    'account_disabled' => 'Vaš nalog je onemogućen. Kontaktirajte administratora.',

    // Laravel's default auth messages
    'messages' => [
        'failed' => 'Nalog sa ovom email adresom ne postoji ili je lozinka netačna.',
    ],
];
