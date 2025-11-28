<?php

namespace App\Http\Controllers\Api\Booking;

use App\Http\Controllers\Controller;
use App\Services\Booking\BookingService;
use Dedoc\Scramble\Attributes\Group;
use Illuminate\Http\JsonResponse;

#[Group('Booking')]
class DestroyController extends Controller
{
    public function __construct(private readonly BookingService $service) {}

    public function __invoke(string $id): JsonResponse
    {
        $result = $this->service->cancelBooking($id);

        return response()->json($result);
    }
}
