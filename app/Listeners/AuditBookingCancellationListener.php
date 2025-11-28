<?php

namespace App\Listeners;

use App\Enums\BookingAuditActionsEnum;
use App\Events\BookingCancelledEvent;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Queue\InteractsWithQueue;

class AuditBookingCancellationListener implements ShouldQueue
{
    use InteractsWithQueue;

    /**
     * Create the event listener.
     */
    public function __construct()
    {
        //
    }

    /**
     * Handle the event.
     */
    public function handle(BookingCancelledEvent $event): void
    {
        $event->booking->audits()->create([
            'user_id' => $event->booking->user_id,
            'action' => BookingAuditActionsEnum::cancelled,
            'data' => $event->booking->toJson(),
        ]);
    }
}
