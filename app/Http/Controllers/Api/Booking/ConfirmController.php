<?php

namespace App\Http\Controllers\Api\Booking;

use App\Http\Controllers\Controller;
use App\Http\Resources\BookingResource;
use App\Services\Booking\BookingService;
use Dedoc\Scramble\Attributes\Group;
use Illuminate\Http\JsonResponse;

#[Group('Booking')]
class ConfirmController extends Controller
{
    public function __construct(private readonly BookingService $service) {}

    public function __invoke(string $id): JsonResponse
    {
        $booking = $this->service->confirmBooking($id);

        return response()->json(new BookingResource($booking));
    }
}
