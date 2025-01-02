<?php

namespace App\Http\Controllers;

use Illuminate\Http\JsonResponse;

abstract class Controller
{
    /**
     * Return response in JSON
     *
     * @param array $data
     */
    public function returnJsonResponse(
        string $message = 'Request Processed Successfully',
        mixed  $data = []
    ): JsonResponse {
        return response()->json([
            'success' => true,
            'message' => $message,
            'data' => $data
        ]);
    }
}
