<?php

namespace App\Services\Room\Contracts;

use App\Models\Room;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

interface RoomRepositoryInterface
{
    public function search(array $filter, int $page = 1): LengthAwarePaginator;

    public function findOrFail(int $id, array $columns = ['*']): Room;
}
