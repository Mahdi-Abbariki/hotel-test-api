<?php

namespace App\Http\Resources;

use App\Enums\BookingStatusesEnum;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class BookingResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'room_id' => (int) $this->room_id,
            'user_id' => $this->when(
                $request->user()?->id === $this->user_id, // || $request->user()?->isAdmin()
                $this->user_id
            ),

            'start_date' => $this->start_date->format('Y-m-d'),
            'end_date' => $this->end_date->format('Y-m-d'),
            'nights' => $this->start_date->diffInDays($this->end_date),

            'total_price' => (int) $this->total_price,
            'currency' => 'USD', // or from config

            'status' => $this->status->value,
            'status_label' => $this->status->label(), // if you have a label() method on enum
            'created_at' => $this->created_at?->toIso8601String(),
            'updated_at' => $this->updated_at?->toIso8601String(),
            'cancelled_at' => $this->when(
                $this->status === BookingStatusesEnum::cancelled,
                $this->deleted_at?->toIso8601String()
            ),

            // only when loaded to avoid N+1
            'room' => RoomResource::make($this->whenLoaded('room')),
            'hotel' => HotelResource::make($this->whenLoaded('hotel')),
            'payment' => PaymentResource::make($this->whenLoaded('payment')),
            'amenities' => AmenityResource::collection(
                $this->whenLoaded('room') ? $this->room->amenities : []
            ),
        ];
    }
}
