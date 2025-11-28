<?php

namespace App\Services\Room;

use Illuminate\Cache\CacheManager;
use Illuminate\Contracts\Cache\Lock;
use Illuminate\Contracts\Cache\LockTimeoutException;

class RoomLockService
{
    public function __construct(private CacheManager $cache) {}

    public function acquire(int $roomId, int $ttl = 600): ?Lock
    {
        $lock = $this->cache->lock("room_lock:$roomId", $ttl);

        return $lock->get() ? $lock : null;
    }

    /**
     * @throws LockTimeoutException
     */
    public function execute(int $roomId, callable $callback, int $ttl = 600)
    {
        return $this->cache->lock("room_lock:$roomId", $ttl)->block(5, $callback);
    }

    public function release(int $roomId): void
    {
        $this->cache->lock("room_lock:$roomId")->forceRelease();
    }
}
