<?php

namespace App\Exceptions;

use Exception;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Response;

class BookingConflictException extends Exception
{
    public function render($request): JsonResponse
    {
        return response()->json(['error' => $this->getMessage()], Response::HTTP_CONFLICT);
    }
}
