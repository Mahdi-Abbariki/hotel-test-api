<?php

namespace App\Models;

use App\Enums\BookingStatusesEnum;
use Illuminate\Database\Eloquent\Attributes\Scope;
use Illuminate\Database\Eloquent\Concerns\HasUlids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOneThrough;
use Illuminate\Database\Eloquent\Relations\MorphOne;
use Illuminate\Database\Eloquent\SoftDeletes;

class Booking extends Model
{
    use HasUlids, SoftDeletes;

    protected $fillable = [
        'room_id', 'user_id', 'start_date', 'end_date', 'total_price', 'status',
    ];

    protected function casts(): array
    {
        return [
            'start_date' => 'date:Y-m-d',
            'end_date' => 'date:Y-m-d',
            'status' => BookingStatusesEnum::class,
        ];
    }

    // Scopes
    #[Scope]
    protected function overlaps($query, $roomId, $start, $end)
    {
        return $query->where('room_id', $roomId)
            ->whereIn('status', [BookingStatusesEnum::pending, BookingStatusesEnum::confirmed])
            ->where(function ($q) use ($start, $end) {
                $q->where('start_date', '<', $end)
                    ->where('end_date', '>', $start);
            });
    }

    // Relationships
    public function hotel(): HasOneThrough
    {
        return $this->hasOneThrough(Hotel::class, Room::class);
    }

    public function room(): BelongsTo
    {
        return $this->belongsTo(Room::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function payments(): MorphOne
    {
        return $this->morphOne(Payment::class, 'paymentable');
    }

    public function audits(): HasMany
    {
        return $this->hasMany(BookingAudit::class);
    }
}
