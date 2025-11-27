<?php

namespace App\Enums;

enum BookingStatusesEnum: string
{
    case pending = 'pending';

    case confirmed = 'confirmed';

    case cancelled = 'cancelled';

    case failed = 'failed';

    public function label(): string
    {
        return match ($this) {
            self::pending => 'در انتظار',
            self::confirmed => 'تایید شده',
            self::cancelled => 'کنسل شده',
            self::failed => 'خطا',
        };
    }
}
