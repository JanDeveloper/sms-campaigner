<?php

namespace App\Http\Responses;

use Filament\Http\Responses\Auth\Contracts\LoginResponse as LoginResponseContract;

class CustomLoginResponse implements LoginResponseContract
{
    public function toResponse($request)
    {
        // Custom login response logic if needed
        return redirect()->intended(filament()->getDefaultPanel()->getUrl());
    }
}
