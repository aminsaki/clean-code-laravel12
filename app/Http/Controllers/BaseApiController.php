<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Exceptions\SalamatApiException;
use Illuminate\Http\JsonResponse;
use Illuminate\Validation\ValidationException;
use Throwable;

class BaseApiController extends Controller
{
    protected function executeAction(callable $action): JsonResponse
    {
        try {
            $result = $action();

            $payload = is_array($result) ? $result : ['data' => $result];

            return $this->successResponse(
                data: $payload['data'] ?? null,
                message: $payload['message'] ?? null,
                statusCode: $payload['statusCode'] ?? 200
            );

        } catch (ValidationException $e) {
            return $this->validationErrorResponse($e);

        } catch (SalamatApiException $e) {
            return $this->apiErrorResponse($e);

        } catch (Throwable $e) {
            return $this->genericErrorResponse($e);
        }
    }

    protected function successResponse(mixed $data, ?string $message, int $statusCode): JsonResponse
    {
        return response()->json([
            'success' => true,
            'message' => $message,
            'data'    => $data,
        ], $statusCode);
    }

    protected function validationErrorResponse(ValidationException $e): JsonResponse
    {
        return response()->json([
            'success' => false,
            'message' => 'خطای اعتبارسنجی',
            'errors'  => $e->errors(),
        ], 422);
    }

    protected function apiErrorResponse(SalamatApiException $e): JsonResponse
    {
        return response()->json([
            'success' => false,
            'message' => $e->getMessage(),
        ], $e->statusCode);
    }

    protected function genericErrorResponse(Throwable $e): JsonResponse
    {
        // اینجا حتماً لاگ کن تو پروژه واقعی
        // \Log::error($e);

        return response()->json([
            'success' => false,
            'message' => 'خطای داخلی سرور',
        ], 500);
    }
}
