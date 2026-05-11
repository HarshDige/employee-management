<?php

namespace App\Helpers;

class ResponseHelper
{
    public static function json($status, $message, $data = [], $statusCode = 200)
    {
        return response()->json([
            'status' => $status,
            'message' => $message,
            'data' => $data
        ], $statusCode);
    }
}
