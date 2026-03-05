<?php

namespace App\Helpers;

use Illuminate\Http\JsonResponse;

class ApiResponseHelper
{
    public static function apiResponse(
        int $status,
        mixed $data,
        string $message = '',
        bool $success = true,
        string $lang = 'fr'
    ): JsonResponse {
        return response()->json([
            'status_code' => $status,
            'success'     => $success,
            'message'     => $message,
            'data'        => $data,
        ], $status);
    }

    public static function success(mixed $data, string $message = '', string $lang = 'fr'): JsonResponse
    {
        return self::apiResponse(200, $data, $message, true, $lang);
    }

    public static function created(mixed $data, string $message = '', string $lang = 'fr'): JsonResponse
    {
        return self::apiResponse(201, $data, $message, true, $lang);
    }

    public static function error(int $status, string $message, string $lang = 'fr'): JsonResponse
    {
        return self::apiResponse($status, null, $message, false, $lang);
    }
}
