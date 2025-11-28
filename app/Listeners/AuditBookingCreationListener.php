<?php

namespace App\Listeners;

use App\Enums\BookingAuditActionsEnum;
use App\Events\BookingCreatedEvent;

class AuditBookingCreationListener
{
    /**
     * Handle the event.
     */
    public function handle(BookingCreatedEvent $event): void
    {
        $event->booking->audits()->create([
            'user_id' => $event->booking->user_id,
            'action' => BookingAuditActionsEnum::created,
            'data' => $event->booking->toJson(),
        ]);
    }
}
