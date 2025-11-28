<?php

namespace App\Services\Booking\Contracts;

use App\Models\Booking;

interface BookingRepositoryInterface
{
    public function create(array $data): Booking;

    public function findById(string $id): Booking;

    public function update(Booking $booking, array $data): bool;

    public function delete(Booking $booking): bool;

    public function isAvailable(int $roomId, string $startDate, string $endDate): bool;
}
