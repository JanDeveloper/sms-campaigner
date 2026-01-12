<?php

namespace App\Helpers;

class CleanJsonResponse
{
    public static function make($data, $status = 200)
    {
        // Clean JSON without BOM
        $json = json_encode($data, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
        
        // Remove any BOM characters
        $json = preg_replace('/^\xEF\xBB\xBF/', '', $json);
        $json = preg_replace('/^[\x00-\x1F\x7F]/', '', $json);
        
        // Set headers manually
        header('Content-Type: application/json; charset=utf-8');
        header('Cache-Control: no-cache, must-revalidate');
        header('Access-Control-Allow-Origin: *');
        header('Access-Control-Allow-Methods: GET, POST, PUT, DELETE, OPTIONS');
        header('Access-Control-Allow-Headers: Content-Type, Authorization, X-Requested-With');
        
        // Set HTTP status code
        http_response_code($status);
        
        // Output clean JSON and exit
        echo $json;
        exit;
    }
}
