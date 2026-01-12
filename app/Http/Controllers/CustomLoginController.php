<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use App\Models\User;
use Illuminate\Validation\ValidationException;

class CustomLoginController extends Controller
{
    public function showLoginForm()
    {
        // Force logout to clear any stale sessions
        Auth::logout();
        
        return view('auth.custom-login');
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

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

        if (Auth::attempt($credentials)) {
            $request->session()->regenerate();
            
            // Redirect to admin dashboard
            return redirect('/admin/filament/admin');
        }

        throw ValidationException::withMessages([
            'email' => 'Prijavljivanje nije uspelo.',
        ]);
    }
}
