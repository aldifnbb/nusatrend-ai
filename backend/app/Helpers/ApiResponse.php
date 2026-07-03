<?php

namespace App\Helpers;

use Illuminate\Http\JsonResponse;

class ApiResponse
{
    /**
     * Mengembalikan response sukses
     *
     * Standar response:
     * {
     * "success": true,
     * "message": "...",
     * "data": {...}
     * }
     *
     * @param string $message Pesan response.
     * @param mixed $data Data yang akan dikirim.
     * @param int $status HTTP Status Code.
     */
    public static function success(
        string $message,
        mixed $data = null,
        int $status = 200
    ): JsonResponse{
        return response()->json([
            'success' => true,
            'message' => $message,
            'data' => $data
        ], $status);
    }

    /**
     * Mengembalikan response error.
     *
     * Standar response
     * {
     * "success": false,
     * "message": "...",
     * "errors": {...}
     * }
     *
     * @param string $message Pesan error.
     * @param mixed $errors Detail error.
     * @param int $status HTTP Status Code.
     */
    public static function error(
        string $message,
        mixed $errors = null,
        int $status = 400
    ): JsonResponse {
        return response()->json([
            'success' => false,
            'message' => $message,
            'errors' => $errors
        ], $status);
    }
}
