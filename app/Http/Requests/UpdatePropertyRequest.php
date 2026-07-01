<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdatePropertyRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'property_type' => 'sometimes|required|string',
            'user_role' => 'sometimes|required|in:owner,agent',

            'notes' => 'nullable|string',

            'area' => 'sometimes|required|numeric',
            'facade' => 'sometimes|required|string',
            'ownership_type' => 'sometimes|required|string',

            'bedrooms' => 'nullable|integer|min:0',
            'bathrooms' => 'nullable|integer|min:0',
            'toilets' => 'nullable|integer|min:0',

            'property_age' => 'sometimes|required|integer|min:0',

            'city' => 'sometimes|required|string',
            'area_name' => 'sometimes|required|string',
            'street' => 'sometimes|required|string',
            'building' => 'sometimes|required|string',
            'floor' => 'sometimes|required|string',
            'property_number' => 'sometimes|required|string',

            'lat' => 'sometimes|required|numeric',
            'lng' => 'sometimes|required|numeric',

            'phone' => 'sometimes|required|string',
            'whatsapp' => 'sometimes|required|string',

            // SERVICES (IMPORTANT FIX)
            'services' => 'sometimes|array',
            'services.*.type' => 'required_with:services|in:sale,yearly_rent,monthly_rent,weekly_rent',
            'services.*.price' => 'required_with:services|numeric|min:0',

            // IMAGES
            'photos' => 'nullable|array',
            'photos.*' => 'image|max:5120',

            // DELETE IMAGES
            'deleted_images' => 'nullable|array',
            'deleted_images.*' => 'integer|exists:property_photos,id',
        ];
    }
}
