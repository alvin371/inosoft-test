<?php

namespace App\Http\Traits;

use Illuminate\Http\JsonResponse;

trait ApiResponse
{
    protected function successList(
        mixed $items,
        array $meta,
        string $message,
        int $code = 200
    ): JsonResponse {
        return response()->json([
            'status_code' => $code,
            'message' => $message,
            'items' => $items,
            'meta' => $meta,
            'success' => true,
            'version' => '1.0.0',
        ], $code);
    }

    protected function successDetail(
        mixed $data,
        string $message,
        int $code = 200
    ): JsonResponse {
        return response()->json([
            'status_code' => $code,
            'message' => $message,
            'data' => $data,
            'success' => true,
            'version' => '1.0.0',
        ], $code);
    }

    protected function errorResponse(
        string $message,
        int $code,
        mixed $errors = null,
        mixed $trace = null
    ): JsonResponse {
        return response()->json([
            'success' => false,
            'error_message' => $message,
            'stack_trace' => $trace,
            'errors' => $errors,
            'status_code' => $code,
            'version' => '1.0.0',
        ], $code);
    }
}
