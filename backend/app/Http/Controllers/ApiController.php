<?php

namespace App\Http\Controllers;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Http\JsonResponse;
use Illuminate\Validation\ValidationException;

abstract class ApiController extends Controller
{
    /**
     * Validate request and return error response if validation fails
     * Provides clear error messages (API-06)
     */
    protected function validateOrErrors(FormRequest $request, callable $callback): JsonResponse
    {
        try {
            $data = $request->validated();
            return response()->json([
                'data' => $callback($data),
            ], 200);
        } catch (ValidationException $e) {
            return response()->json([
                'error' => 'Validation failed',
                'message' => 'The given data was invalid.',
                'errors' => $e->errors(), // Detailed validation errors (API-06)
            ], 422);
        }
    }

    /**
     * Standard success response
     */
    protected function success($data, string $message = null, int $status = 200): JsonResponse
    {
        $response = ['data' => $data];

        if ($message) {
            $response['message'] = $message;
        }

        return response()->json($response, $status);
    }

    /**
     * Standard error response
     */
    protected function error(string $message, int $status = 400, array $errors = null): JsonResponse
    {
        $response = [
            'error' => $message,
        ];

        if ($errors) {
            $response['errors'] = $errors;
        }

        return response()->json($response, $status);
    }
}
