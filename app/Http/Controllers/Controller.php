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
        return response()->json(array_merge([
            'success' => true,
            'message' => $message,
        ], $data), 200);
    }
}
