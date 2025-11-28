<?php

namespace App\Listeners;

use App\Enums\BookingAuditActionsEnum;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Queue\InteractsWithQueue;

class AuditBookingConfirmedListener implements ShouldQueue
{
    use InteractsWithQueue;

    /**
     * Handle the event.
     */
    public function handle(object $event): void
    {
        $event->booking->audits()->create([
            'user_id' => $event->booking->user_id,
            'action' => BookingAuditActionsEnum::confirmed,
            'data' => $event->booking->toJson(),
        ]);
    }
}
