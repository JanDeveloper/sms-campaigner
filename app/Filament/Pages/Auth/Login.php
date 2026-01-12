<?php

namespace App\Filament\Pages\Auth;

use DanHarrin\LivewireRateLimiting\Exceptions\TooManyRequestsException;
use Filament\Facades\Filament;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Form;
use Filament\Http\Responses\Auth\Contracts\LoginResponse;
use Filament\Pages\Auth\Login as BaseLogin;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;

class Login extends BaseLogin
{
    protected static string $view = 'filament.pages.auth.login';

    public function authenticate(): ?LoginResponse
    {
        try {
            $this->rateLimit(5);
        } catch (TooManyRequestsException $exception) {
            throw ValidationException::withMessages([
                'login' => __('filament::login.messages.throttled', [
                    'seconds' => $exception->secondsUntilAvailable,
                    'minutes' => ceil($exception->secondsUntilAvailable / 60),
                ]),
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

        if (!Filament::auth()->attempt($data)) {
            throw ValidationException::withMessages([
                'login' => __('filament::login.messages.failed'),
            ]);
        }

        return app(LoginResponse::class);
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
}
