<?php

namespace App\Filament\Pages;

use DanHarrin\LivewireRateLimiting\Exceptions\TooManyRequestsException;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Form;
use Filament\Http\Responses\Auth\Contracts\LoginResponse;
use Filament\Pages\Page;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;

class CustomLogin extends Page
{
    protected static string|BackedEnum|null $navigationIcon = 'heroicon-o-document-text';

    protected static string $view = 'filament.pages.custom-login';

    public ?array $data = [];

    public function mount(): void
    {
        if (auth()->check()) {
            redirect()->intended(filament()->getUrl());
        }

        $this->form->fill();
    }

    public function form(Form $form): Form
    {
        return $form
            ->schema([
                TextInput::make('email')
                    ->label('Email adresa')
                    ->required()
                    ->email()
                    ->autocomplete(false)
                    ->autofocus()
                    ->extraInputAttributes(['tabindex' => 1]),
                TextInput::make('password')
                    ->label('Lozinka')
                    ->required()
                    ->password()
                    ->autocomplete('current-password')
                    ->extraInputAttributes(['tabindex' => 2]),
            ])
            ->statePath('data');
    }

    public function authenticate(): ?LoginResponse
    {
        try {
            $this->rateLimit(5);
        } catch (TooManyRequestsException $exception) {
            throw ValidationException::withMessages([
                'email' => 'Previše pokušaja prijave. Pokušajte ponovo za ' . $exception->secondsUntilAvailable . ' sekundi.',
            ]);
        }

        $data = $this->form->getState();

        // Custom validation
        $user = \App\Models\User::where('email', $data['email'])->first();

        if (!$user) {
            throw ValidationException::withMessages([
                'email' => 'Nalog sa ovom email adresom ne postoji.',
            ]);
        }

        if (!Hash::check($data['password'], $user->password)) {
            throw ValidationException::withMessages([
                'password' => 'Lozinka je netačna.',
            ]);
        }

        if (isset($user->active) && !$user->active) {
            throw ValidationException::withMessages([
                'email' => 'Vaš nalog je onemogućen. Kontaktirajte administratora.',
            ]);
        }

        if (!auth()->attempt($data)) {
            throw ValidationException::withMessages([
                'email' => 'Prijavljivanje nije uspelo.',
            ]);
        }

        return app(LoginResponse::class);
    }
}
