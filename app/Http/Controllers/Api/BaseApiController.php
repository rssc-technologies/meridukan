<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\JsonResponse;
use Throwable;
use Illuminate\Http\Request;
class BaseApiController extends Controller
{
    protected function successResponse(string $message, array $data = [], int $statusCode = 200): JsonResponse
    {
        return response()->json([
            'status' => true,
            'message' => $message,
            'data' => empty($data) ? (object) [] : $data,
        ], $statusCode);
    }

    protected function errorResponse(string $message, int $statusCode = 400, array $errors = []): JsonResponse
    {
        $response = [
            'status' => false,
            'message' => $message,
        ];

        if (! empty($errors)) {
            $response['errors'] = $errors;
        }

        return response()->json($response, $statusCode);
    }

    protected function exceptionResponse(Throwable $exception, string $message, int $statusCode = 500): JsonResponse
    {
        $response = [
            'status' => false,
            'message' => $message,
        ];

        if (config('app.debug')) {
            $response['error'] = $exception->getMessage();
        }

        return response()->json($response, $statusCode);
    }
}
