<?php

namespace App\Traits;

use Illuminate\Http\JsonResponse;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

trait HttpResponses
{
    protected function success(
        mixed $data = null,
        string $message = 'Success',
        int $statusCode = 200
    ): JsonResponse|AnonymousResourceCollection {

        if ($data instanceof AnonymousResourceCollection) {

            return $data->additional([
                'status' => true,
                'isSuccess' => true,
                'message' => $message,
            ]);
        }

        return response()->json([
            'status' => true,
            'isSuccess' => true,
            'message' => $message,
            'data' => $data,
        ], $statusCode);
    }

    protected function error(
        string $message = 'Error',
        mixed $errors = null,
        int $statusCode = 400
    ): JsonResponse {

        return response()->json([
            'status' => false,
            'isSuccess' => false,
            'message' => $message,
            'errors' => $errors,
        ], $statusCode);
    }
}