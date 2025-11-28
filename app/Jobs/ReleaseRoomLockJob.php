<?php

namespace App\Jobs;

use App\Services\Room\RoomLockService;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;

class ReleaseRoomLockJob implements ShouldQueue
{
    use Queueable;

    public function __construct(private int $roomId) {}

    public function handle(RoomLockService $lockService): void
    {
        $lockService->release($this->roomId);
    }
}
