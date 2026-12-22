<?php

namespace App\Support\Facades;

use App\Support\ApiResponse;
use Illuminate\Support\Facades\Facade;

/**
 * @method static \Illuminate\Http\JsonResponse response($status, $message, $data, ...$extraData)
 * @method static \Illuminate\Http\JsonResponse notFound($message = '')
 *
 * @see \App\Support\ApiResponse
 */
class API extends Facade
{
    protected static function getFacadeAccessor()
    {
        return ApiResponse::class;
    }
}
