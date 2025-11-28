<?php

namespace App\Services\Booking\Repositories;

use App\Models\Booking;
use App\Services\Booking\Contracts\BookingRepositoryInterface;
use Illuminate\Support\Facades\DB;

class BookingEloquentRepository implements BookingRepositoryInterface
{
    public function __construct() {}

    public function create(array $data): Booking
    {
        return DB::transaction(function () use ($data) {
            return Booking::create($data);
        });
    }

    public function findById(string $id): Booking
    {
        return Booking::findOrFail($id);
    }

    public function update(Booking $booking, array $data): bool
    {
        return $booking->update($data);
    }

    public function delete(Booking $booking): bool
    {
        return $booking->delete();
    }

    public function isAvailable(int $roomId, string $startDate, string $endDate): bool
    {
        return Booking::overlaps($roomId, $startDate, $endDate)->doesntExist();
    }
}
