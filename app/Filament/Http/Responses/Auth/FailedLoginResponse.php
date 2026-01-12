<?php

namespace App\Filament\Http\Responses\Auth;

use Filament\Http\Responses\Auth\Contracts\FailedLoginResponse as FailedLoginResponseContract;
use Illuminate\Validation\ValidationException;
use Illuminate\Support\Facades\Hash;
use App\Models\User;

class FailedLoginResponse implements FailedLoginResponseContract
{
    public function toResponse($request)
    {
        $credentials = $request->only('email', 'password');
        
        // Custom validation
        $user = User::where('email', $credentials['email'])->first();
        
        if (!$user) {
            throw ValidationException::withMessages([
                'email' => 'Nalog sa ovom email adresom ne postoji.',
            ]);
        }
        
        if (!Hash::check($credentials['password'], $user->password)) {
            throw ValidationException::withMessages([
                'password' => 'Lozinka je netačna.',
            ]);
        }
        
        if (isset($user->active) && !$user->active) {
            throw ValidationException::withMessages([
                'email' => 'Vaš nalog je onemogućen. Kontaktirajte administratora.',
            ]);
        }
        
        // Default failed response
        throw ValidationException::withMessages([
            'email' => 'Prijavljivanje nije uspelo.',
        ]);
    }
}
