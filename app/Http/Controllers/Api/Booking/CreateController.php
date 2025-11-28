<?php

namespace App\Http\Controllers\Api\Booking;

use App\Exceptions\BookingConflictException;
use App\Exceptions\RoomLockedException;
use App\Http\Controllers\Controller;
use App\Http\Requests\Api\Booking\CreateRequest;
use App\Http\Resources\BookingResource;
use App\Services\Booking\BookingService;
use Dedoc\Scramble\Attributes\Group;

#[Group('Booking')]
class CreateController extends Controller
{
    public function __construct(private readonly BookingService $service) {}

    public function __invoke(CreateRequest $request)
    {
        try {
            $booking = $this->service->createBooking($request->validated());
        } catch (BookingConflictException $e) {
            return response()->validationError('Booking Conflict');
        } catch (RoomLockedException $e) {
            return response()->validationError('Room Locked');
        }

        return response()->json(new BookingResource($booking));
    }
}
