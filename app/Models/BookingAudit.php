<?php

namespace App\Models;

use App\Enums\BookingAuditActionsEnum;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOneThrough;

class BookingAudit extends Model
{
    protected $fillable = [
        'booking_id',
        'user_id',
        'action',
        'data',
    ];

    protected function casts(): array
    {
        return [
            'action' => BookingAuditActionsEnum::class,
            'data' => 'array',
        ];
    }

    // Relationships
    public function room(): HasOneThrough
    {
        return $this->hasOneThrough(Room::class, Booking::class);
    }

    public function booking(): BelongsTo
    {
        return $this->belongsTo(Booking::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
