<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use App\Models\User;
use Illuminate\Validation\ValidationException;
use Illuminate\Support\Facades\Log;

class CustomAuthMiddleware
{
    public function handle(Request $request, Closure $next)
    {
        // Debug: Log all POST requests
        if ($request->isMethod('post')) {
            $path = $request->path();
            Log::info('POST request to: ' . $path);
            
            // Check for various Filament login routes
            if ($path === 'admin/login' || $path === 'filament/admin/login' || str_contains($path, 'login')) {
                Log::info('Processing login request for path: ' . $path);
                
                $credentials = $request->only('email', 'password');
                Log::info('Credentials: ' . json_encode($credentials));
                
                if (isset($credentials['email']) && isset($credentials['password'])) {
                    // Check if user exists
                    $user = User::where('email', $credentials['email'])->first();
                    
                    if (!$user) {
                        Log::info('User not found: ' . $credentials['email']);
                        throw ValidationException::withMessages([
                            'email' => 'Nalog sa ovom email adresom ne postoji.',
                        ]);
                    }
                    
                    // Check if password is correct
                    if (!Hash::check($credentials['password'], $user->password)) {
                        Log::info('Password incorrect for: ' . $credentials['email']);
                        throw ValidationException::withMessages([
                            'password' => 'Lozinka je netačna.',
                        ]);
                    }
                    
                    // Check if user is active
                    if (isset($user->active) && !$user->active) {
                        Log::info('User inactive: ' . $credentials['email']);
                        throw ValidationException::withMessages([
                            'email' => 'Vaš nalog je onemogućen. Kontaktirajte administratora.',
                        ]);
                    }
                    
                    Log::info('Validation passed for: ' . $credentials['email']);
                }
            }
        }
        
        return $next($request);
    }
}
