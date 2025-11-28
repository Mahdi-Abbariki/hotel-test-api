<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class RoomResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'hotel_id' => $this->hotel_id,
            'number' => $this->number,
            'price' => $this->price,
            'capacity' => $this->capacity,
            'meta' => $this->meta,

            // available when with_hotel is sent in the request
            'hotel' => $this->when(isset($this->with_hotel), [
                'id' => $this->hotel->id,
                'name' => $this->hotel->name,
                'city' => $this->hotel->city_name,
            ]),

            // amenities list
            'amenities' => AmenityResource::collection($this->whenLoaded('amenities')),
        ];
    }
}
