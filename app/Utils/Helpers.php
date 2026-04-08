<?php

if (!function_exists('serverError')) {
    function serverError($exception): \Illuminate\Http\Response  | \Illuminate\Contracts\Foundation\Application  | \Illuminate\Contracts\Routing\ResponseFactory
    {
        return response(['status' => 'server_error', 'statusCode' => 500, 'message' => $exception->getMessage()], 500);
    }
}

if (!function_exists('validateError')) {
    function validateError($data, $override = false): \Illuminate\Http\Response  | \Illuminate\Contracts\Foundation\Application  | \Illuminate\Contracts\Routing\ResponseFactory
    {
        $errors       = [];
        $errorPayload = !$override ? $data->getMessages() : $data;
        foreach ($errorPayload as $key => $value) {
            $errors[$key] = $value[0];
        }
        return response(['status' => 'validate_error', 'statusCode' => 422, 'data' => $errors], 422);
    }
}

if (!function_exists('messageResponse')) {
    function messageResponse($message = 'No data found', $statusCode = 404, $status = 'error'): \Illuminate\Http\Response  | \Illuminate\Contracts\Foundation\Application  | \Illuminate\Contracts\Routing\ResponseFactory
    {
        return response(['status' => $status, 'statusCode' => $statusCode, 'message' => $message], $statusCode);
    }
}

if (!function_exists('entityResponse')) {
    function entityResponse($data = null, $statusCode = 200, $status = 'success', $message = null): \Illuminate\Http\Response  | \Illuminate\Contracts\Foundation\Application  | \Illuminate\Contracts\Routing\ResponseFactory
    {
        $payload = ['status' => $status, 'statusCode' => $statusCode, 'data' => $data];
        if ($message) {
            $payload['message'] = $message;
        }
        return response($payload, $statusCode);
    }
}

if (!function_exists('cPaginate')) {
    function cPaginate($payload)
    {
        return [
            'data' => $payload['data'],
            'meta' => [
                'total'        => $payload['total'],
                'per_page'     => $payload['per_page'],
                'current_page' => $payload['current_page'],
                'last_page'    => $payload['last_page'],
                'next'         => $payload['next_page_url'],
                'prev'         => $payload['prev_page_url'],
            ],
        ];
    }
}
