<?php

namespace App\Helpers;

use Illuminate\Http\JsonResponse;

class JsonResponseHelper
{
    public static function success($data = null, $message = null, $status = 200)
    {
        error_log("JsonResponseHelper::success called");
        
        $response = [
            'success' => true,
        ];

        if ($data !== null) {
            $response['data'] = $data;
        }

        if ($message !== null) {
            $response['message'] = $message;
        }

        return self::cleanJsonResponse($response, $status);
    }

    public static function error($message, $status = 400, $errors = null)
    {
        error_log("JsonResponseHelper::error called");
        
        $response = [
            'success' => false,
            'message' => $message,
        ];

        if ($errors !== null) {
            $response['errors'] = $errors;
        }

        return self::cleanJsonResponse($response, $status);
    }

    private static function cleanJsonResponse($data, $status)
    {
        $json = json_encode($data, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
        
        // Debug: log original JSON
        error_log("Original JSON: " . $json);
        
        // Remove BOM if present
        $cleaned = preg_replace('/^\xEF\xBB\xBF/', '', $json);
        
        // Debug: log if BOM was removed
        if ($json !== $cleaned) {
            error_log("BOM removed from JSON response");
        }
        
        error_log("Cleaned JSON: " . $cleaned);
        
        // Create response with clean content
        $response = new \Illuminate\Http\Response($cleaned, $status, [
            'Content-Type' => 'application/json; charset=utf-8'
        ]);
        
        return $response;
    }
}
