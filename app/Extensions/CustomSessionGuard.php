<?php

namespace App\Extensions;

use Illuminate\Auth\SessionGuard;
use Illuminate\Contracts\Auth\Authenticatable;
use Illuminate\Validation\ValidationException;
use Illuminate\Support\Facades\Hash;
use App\Models\User;

class CustomSessionGuard extends SessionGuard
{
    public function attempt(array $credentials = [], $remember = false)
    {
        $this->fireAttemptEvent($credentials, $remember);

        $user = $this->provider->retrieveByCredentials($credentials);
        
        // Custom validation
        if ($user && method_exists($user, 'getEmail')) {
            $emailUser = User::where('email', $credentials['email'])->first();
            
            if (!$emailUser) {
                throw ValidationException::withMessages([
                    'email' => 'Nalog sa ovom email adresom ne postoji.',
                ]);
            }
            
            if (!Hash::check($credentials['password'], $emailUser->password)) {
                throw ValidationException::withMessages([
                    'password' => 'Lozinka je netačna.',
                ]);
            }
            
            if (isset($emailUser->active) && !$emailUser->active) {
                throw ValidationException::withMessages([
                    'email' => 'Vaš nalog je onemogućen. Kontaktirajte administratora.',
                ]);
            }
        }

        if ($this->hasValidCredentials($user, $credentials)) {
            return $this->login($user, $remember);
        }

        // If user exists but password is wrong
        if ($user) {
            throw ValidationException::withMessages([
                'password' => 'Lozinka je netačna.',
            ]);
        }

        // If user doesn't exist
        throw ValidationException::withMessages([
            'email' => 'Nalog sa ovom email adresom ne postoji.',
        ]);
    }
}
