<?php

namespace App\Providers\Filament;

use Filament\Panel;
use Filament\PanelProvider;

class AdminPanelProvider extends PanelProvider
{
    public function panel(Panel $panel): Panel
    {
        return $panel
            ->default()
            ->id('admin')
            ->path('admin')
            ->authGuard('web')
            ->authPasswordBroker('users')
            ->renderHook(
                'panels::head.end',
                fn (): string => '
                    <meta name="locale" content="sr">
                    <script>
                        // Suppress livewire.js errors
                        window.addEventListener("error", function(e) {
                            if (e.filename && e.filename.includes("livewire.js")) {
                                e.preventDefault();
                                return true;
                            }
                        }, true);
                        
                        // Suppress uncaught promise rejections
                        window.addEventListener("unhandledrejection", function(e) {
                            if (e.reason && e.reason.message && e.reason.message.includes("livewire")) {
                                e.preventDefault();
                                return true;
                            }
                        });
                    </script>
                '
            );
    }
}



