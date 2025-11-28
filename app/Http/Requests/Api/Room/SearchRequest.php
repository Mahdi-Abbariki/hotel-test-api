<?php

namespace App\Http\Requests\Api\Room;

use Illuminate\Foundation\Http\FormRequest;

class SearchRequest extends FormRequest
{
    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'available_from' => 'required_with:available_to|date:Y-m-d|lte:available_to',
            'available_to' => 'required_with:available_from|date:Y-m-d|gte:available_from',
            'min_capacity' => 'nullable|numeric|min:1',
            'amenities' => 'nullable|array',
            'amenities.*' => 'numeric|exists:amenities,id',
            'price_from' => 'required_with:price_to|numeric|min:0|lte:price_to',
            'price_to' => 'required_with:price_from|numeric|min:0|gte:price_from',
        ];
    }
}
