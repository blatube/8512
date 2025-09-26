<?php

namespace App\Http\Controllers;

use Illuminate\Http\JsonResponse;

abstract class Controller
{
    public function response($data, $errors = null, $message = null, $status = 200): JsonResponse
    {
        return response()->json([
            'data' => $data,
            'errors' => $errors,
            'message' => $message
        ], $status);
    }
}
