<?php

namespace App\Enums;

enum BookingAuditActionsEnum: string
{
    case cancelled = 'cancelled';

    case created = 'created';

    case confirmed = 'confirmed';
}
