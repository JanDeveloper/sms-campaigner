<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class RemoveBOM
{
    public function handle(Request $request, Closure $next)
    {
        $response = $next($request);
        
        // Remove BOM from all responses
        if (method_exists($response, 'getContent')) {
            $content = $response->getContent();
            
            // Remove UTF-8 BOM
            $content = preg_replace('/^\xEF\xBB\xBF/', '', $content);
            
            // Remove any other BOM characters
            $content = preg_replace('/\x{FEFF}/u', '', $content);
            
            $response->setContent($content);
            
            // Log BOM removal for debugging
            if (preg_match('/^\xEF\xBB\xBF/', $response->getContent())) {
                error_log('BOM detected and removed from response');
            }
        }
        
        return $response;
    }
}
