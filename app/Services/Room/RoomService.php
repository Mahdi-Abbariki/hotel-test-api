<?php

namespace App\Services\Room;

use App\Services\Room\Contracts\RoomRepositoryInterface;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

class RoomService
{
    public function __construct(
        private readonly RoomRepositoryInterface $repository
    ) {}

    public function search(array $filters): LengthAwarePaginator
    {
        return $this->repository->search($filters);
    }
}
