<?php

namespace App\Exceptions;

use Exception;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Response;

class RoomLockedException extends Exception
{
    public function render($request): JsonResponse
    {
        return response()->json(['error' => $this->getMessage()], Response::HTTP_LOCKED);
    }
}
