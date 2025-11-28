<?php

namespace App\Services\Room\Repositories;

use App\Services\Room\Contracts\RoomRepositoryInterface;
use Illuminate\Cache\CacheManager;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

class RoomCacheRepository implements RoomRepositoryInterface
{
    private static $ttl = 3600;

    public function __construct(
        private readonly RoomRepositoryInterface $repository,
        private readonly CacheManager $cache
    ) {}

    public function search(array $filter, int $page = 1): LengthAwarePaginator
    {
        $key = $this->getSearchCacheKey($filter, $page);

        // flush tag room on room CRUD
        return $this->cache->tags(['rooms'])->remember($key, self::$ttl, function () use ($filter) {
            return $this->repository->search($filter);
        });
    }

    private function getSearchCacheKey(array $filter, int $page): string
    {
        $payload = [
            'filter' => $filter,
            'page' => $page,
        ];

        return 'rooms:search:'.hash('sha256', serialize($payload));
    }
}
