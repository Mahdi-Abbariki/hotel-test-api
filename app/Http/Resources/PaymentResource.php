<?php

namespace App\Http\Resources;

use App\Enums\PaymentStatusesEnum;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class PaymentResource extends JsonResource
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
            'status' => $this->status,
            'amount' => (int) $this->amount,
            'tracking_code' => $this->tracking_code,
            'provider' => $this->provider,
            'paid_at' => $this->when($this->status === PaymentStatusesEnum::success, $this->updated_at),
        ];
    }
}
