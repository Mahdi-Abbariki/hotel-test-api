<?php

namespace App\Enums;

enum PaymentStatusesEnum: string
{
    case pending = 'pending';

    case success = 'success';

    case failed = 'failed';
}
