<?php

namespace App\Models;

use App\Enums\PaymentStatusesEnum;
use Illuminate\Database\Eloquent\Casts\AsArrayObject;
use Illuminate\Database\Eloquent\Concerns\HasUlids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\MorphTo;

class Payment extends Model
{
    use HasUlids;

    protected function casts(): array
    {
        return [
            'status' => PaymentStatusesEnum::class,
            'meta' => AsArrayObject::class,
        ];
    }

    public function paymentable(): MorphTo
    {
        return $this->morphTo('paymentable');
    }
}
