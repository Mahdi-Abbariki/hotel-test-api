<?php

namespace App\Services\Room;

use App\Services\Room\Contracts\RoomRepositoryInterface;
use Carbon\Carbon;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

class RoomService
{
    public function __construct(
        private readonly RoomRepositoryInterface $repository,
        // private readonly DiscountStrategyInterface $discountStrategy,
    ) {}

    public function search(array $filters, int $page = 1): LengthAwarePaginator
    {
        return $this->repository->search($filters, $page);
    }

    public function calculateTotalPrice(
        int $roomId,
        string|Carbon $startDate,
        string|Carbon $endDate,
        ?array $context = []
    ): int {
        $startDate = Carbon::parse($startDate);
        $endDate = Carbon::parse($endDate);

        $nights = $startDate->diffInDays($endDate);
        if ($nights <= 0) {
            throw new \InvalidArgumentException('End date must be after start date');
        }

        $room = $this->repository->findOrFail($roomId, ['id', 'price', 'meta']);

        $price = $room->price * $nights;

        // apply discounts (strategy pattern)
        // $discount = $this->discountStrategy->calculate($room);

        return (int) round($price);
    }
}
