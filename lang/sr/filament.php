<?php

return [
    /*
    |--------------------------------------------------------------------------
    | Filament Authentication Language Lines
    |--------------------------------------------------------------------------
    |
    | The following language lines are used during Filament authentication
    | for various messages that we need to display to the user.
    |
    */

    'auth' => [
        'login' => [
            'title' => 'Login',
            'email' => 'Email Address',
            'password' => 'Password',
            'remember' => 'Remember Me',
            'submit' => 'Sign In',
            'description' => 'Enter your credentials to access',
            'test_data' => 'Test data',
            'test_email' => 'admin@example.com',
            'test_password' => 'password123',
            'failed' => 'Nalog sa ovom email adresom ne postoji ili je lozinka netačna.',
            'throttled' => 'Previše pokušaja prijave. Pokušajte ponovo za :seconds sekundi.',
        ],
        'register' => [
            'title' => 'Registrujte se',
            'name' => 'Ime',
            'email' => 'Email adresa',
            'password' => 'Lozinka',
            'password_confirmation' => 'Potvrda lozinke',
            'submit' => 'Registrujte se',
        ],
        'forgot_password' => [
            'title' => 'Zaboravljena lozinka',
            'email' => 'Email adresa',
            'submit' => 'Pošaljite link za resetovanje lozinke',
            'sent' => 'Link za resetovanje lozinke je poslat na vašu email adresu.',
            'failed' => 'Nalog sa ovom email adresom ne postoji.',
        ],
        'reset_password' => [
            'title' => 'Resetovanje lozinke',
            'email' => 'Email adresa',
            'password' => 'Nova lozinka',
            'password_confirmation' => 'Potvrda nove lozinke',
            'submit' => 'Resetujte lozinku',
            'success' => 'Vaša lozinka je uspešno resetovana.',
            'failed' => 'Link za resetovanje lozinke je nevažeći ili je istekao.',
        ],
    ],

    // Direct login messages
    'login' => [
        'messages' => [
            'failed' => 'Nalog sa ovom email adresom ne postoji ili je lozinka netačna.',
            'throttled' => 'Previše pokušaja prijave. Pokušajte ponovo za :seconds sekundi.',
        ],
    ],
    'app' => [
        'home' => 'Početna',
        'statistics' => 'Statistika',
        'admin' => 'Admin',
        'welcome_to_sms_application_homepage' => 'Dobrodošli na početnu stranicu SMS Aplikacije',
        'choose_desired_page_by_clicking_button' => 'Izaberite klikom na dugme željenu stranicu',
        'access_admin_panel_to_manage_system' => 'Pristupite administratorskom panelu za upravljanje sistemom',
        'open_admin' => 'Otvori Admin',
        'statistics_description' => 'Pregled svih kampanja, klijenata i poruka u sistemu',
        'active_campaigns' => 'Aktivne kampanje',
        'total_registered_clients' => 'Ukupno registrovanih klijenata',
        'sent_sms_messages' => 'Poslatih SMS poruka',
        'system_information' => 'Informacije o sistemu',
        'campaigns_description' => 'Kreirajte i upravljajte SMS kampanjama za vaše klijente',
        'clients_description' => 'Dodajte i organizujte klijente u grupe za lakše slanje',
        'messages_description' => 'Pratite status poslatih SMS poruka i analize',
        'export_description' => 'Izvezite podatke o klijentima za analizu i backup',
        'back_to_homepage' => 'Nazad na početnu',
        'homepage' => 'Početna',
        'view_number_of_campaigns_clients_and_messages' => 'Pregled broja kampanja, klijenata i poruka',
        'application_features' => 'Mogućnosti aplikacije',
        'campaigns' => 'Kampanje',
        'create_and_manage_sms_campaigns' => 'Kreirajte i upravljajte SMS kampanjama',
        'clients' => 'Klijenti',
        'organize_clients_into_groups' => 'Organizujte klijente u grupe',
        'messages' => 'Poruke',
        'track_status_of_sent_messages' => 'Pratite status poslatih poruka',
        'export' => 'Izvoz',
        'export_data_for_analysis' => 'Izvezite podatke za analizu',
    ],
];
