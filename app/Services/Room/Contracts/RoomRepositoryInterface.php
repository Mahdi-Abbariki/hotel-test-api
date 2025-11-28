<?php

namespace App\Services\Room\Contracts;

use Illuminate\Contracts\Pagination\LengthAwarePaginator;

interface RoomRepositoryInterface
{
    public function search(array $filter, int $page = 1): LengthAwarePaginator;
}
