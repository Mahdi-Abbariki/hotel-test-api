<?php

namespace App\Services\Booking;

use App\Enums\BookingStatusesEnum;
use App\Events\BookingCancelledEvent;
use App\Events\BookingCreatedEvent;
use App\Exceptions\BookingConflictException;
use App\Exceptions\RoomLockedException;
use App\Jobs\ReleaseRoomLockJob;
use App\Models\Booking;
use App\Services\Booking\Contracts\BookingRepositoryInterface;
use App\Services\Room\RoomLockService;
use App\Services\Room\RoomService;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\UnauthorizedException;
use InvalidArgumentException;

class BookingService
{
    public function __construct(
        private readonly BookingRepositoryInterface $repository,
        private RoomService $roomService,
        private readonly RoomLockService $roomLockService,
        //        private readonly CancellationPolicyInterface $cancellationPolicy
    ) {}

    /**
     * @throws BookingConflictException
     * @throws RoomLockedException
     */
    public function createBooking(array $data): Booking
    {
        $roomId = (int) $data['room_id'];

        return $this->roomLockService->execute($roomId, function () use ($roomId, $data) {
            $startDate = $data['start_date'];
            $endDate = $data['end_date'];

            // Double-check availability under lock
            if (! $this->repository->isAvailable($roomId, $startDate, $endDate)) {
                throw new BookingConflictException('Room no longer available.');
            }

            $totalPrice = $this->roomService->calculateTotalPrice(
                $roomId,
                $startDate,
                $endDate
            );

            $booking = $this->repository->create([
                'room_id' => $roomId,
                'user_id' => auth()->id(),
                'start_date' => $startDate,
                'end_date' => $endDate,
                'total_price' => $totalPrice,
                'status' => BookingStatusesEnum::pending,
            ]);
            $booking->load('room');

            // Auto-release lock after 10 minutes if payment not completed
            ReleaseRoomLockJob::dispatch($roomId)->delay(now()->addMinutes(10));

            event(new BookingCreatedEvent($booking));

            return $booking;
        }, 600); // 10 minutes TTL
    }

    public function confirmBooking(string $bookingId): Booking
    {
        $booking = $this->repository->findById($bookingId);
        if ($booking->status !== BookingStatusesEnum::pending) {
            throw new InvalidArgumentException('Booking cannot be confirmed.');
        }

        $this->repository->update($booking, ['status' => BookingStatusesEnum::confirmed]);
        $this->roomLockService->release($booking->room_id);

        // Send confirmation email via queue
        // SendConfirmationEmailJob::dispatch($booking);

        return $booking;
    }

    /**
     * @throws InvalidArgumentException
     * @throws UnauthorizedException
     */
    public function cancelBooking(string $bookingId): array
    {
        $booking = $this->repository->findById($bookingId);

        if ($booking->status === BookingStatusesEnum::cancelled) {
            throw new InvalidArgumentException('Booking already cancelled.');
        }

        if ($booking->user_id !== Auth::id()) {
            throw new UnauthorizedException('Not authorized to cancel this booking.');
        }

        $refund = $booking->total_price;
        //        $refund = $this->cancellationPolicy->calculateRefund($booking);

        $this->repository->update($booking, ['status' => BookingStatusesEnum::cancelled]);

        // Process refund (integrate with payment gateway mock)
        // $this->paymentService->refund($booking->payment, $refund);

        // Unlock room
        $this->roomLockService->release($booking->room_id);

        // Audit and notify
        event(new BookingCancelledEvent($booking));

        return ['refund' => $refund, 'message' => 'Booking cancelled successfully.'];
    }
}
