<?php

namespace App\Support;

use Illuminate\Http\JsonResponse;

/**
 * Builds the JSON envelope used by the API: {"STATUS": "200", "MESSAGE": "...", "DATA": ...}.
 *
 * Replaces the abandoned obiefy/api-response package with the same output, driven by config/api.php.
 */
class ApiResponse
{
    /**
     * @param int $status HTTP status code, also included in the body
     * @param string $message
     * @param mixed $data
     * @param array ...$extraData additional top-level keys merged into the body
     * @return JsonResponse
     */
    public function response($status, $message, $data, ...$extraData)
    {
        $json = [
            config('api.keys.status') => config('api.stringify') ? strval($status) : $status,
            config('api.keys.message') => $message,
            config('api.keys.data') => $data,
        ];

        foreach ($extraData as $extra) {
            $json = array_merge($json, $extra);
        }

        return config('api.matchstatus') ? response()->json($json, $status) : response()->json($json);
    }

    /**
     * @param string $message
     * @return JsonResponse
     */
    public function notFound($message = '')
    {
        if (empty($message)) {
            $message = config('api.messages.notfound');
        }

        return $this->response(config('api.codes.notfound'), $message, []);
    }
}
