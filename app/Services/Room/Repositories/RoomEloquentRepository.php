<?php

namespace App\Services\Room\Repositories;

use App\Enums\BookingStatusesEnum;
use App\Models\Room;
use App\Services\Room\Contracts\RoomRepositoryInterface;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

class RoomEloquentRepository implements RoomRepositoryInterface
{
    public function search(array $filter, int $page = 1): LengthAwarePaginator
    {
        return Room::query()
            ->with(['amenities'])

            // Capacity
            ->when($filter['min_capacity'] ?? null, fn ($q, $v) => $q->where('capacity', '>=', $v))

            // Price range
            ->when($filter['price_from'] ?? null, fn ($q, $v) => $q->where('price', '>=', $v))
            ->when($filter['price_to'] ?? null, fn ($q, $v) => $q->where('price', '<=', $v))

            // Amenities (must match at least one)
            ->when(! empty($filter['amenities']), fn ($q) => $q->whereHas('amenities', fn ($q2) => $q2->whereIn('amenities.id', $filter['amenities'])))

            // Availability
            ->when(
                ! empty($filter['available_from']) && ! empty($filter['available_to']),
                fn ($q) => $q->whereDoesntHave('bookings', function ($q2) use ($filter) {
                    $q2->where('status', BookingStatusesEnum::confirmed)
                        ->where(function ($q3) use ($filter) {
                            $q3->where('start_date', '<=', $filter['available_to'])
                                ->where('end_date', '>=', $filter['available_from']);
                        });
                })
            )

            ->paginate(page: $page);
    }

    public function findOrFail(int $id, array $columns = ['*']): Room
    {
        return Room::query()
            ->select($columns)
            ->findOrFail($id);
    }
}
