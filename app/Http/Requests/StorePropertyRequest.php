<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StorePropertyRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'property_type' => 'required|string',
            'user_role' => 'required|in:owner,agent',
            'notes' => 'nullable|string',
            'area' => 'required|numeric',
            'facade' => 'required|string',
            'ownership_type' => 'required|string',
            'bedrooms' => 'nullable|integer|min:0',
            'bathrooms' => 'nullable|integer|min:0',
            'toilets' => 'nullable|integer|min:0',
            'property_age' => 'required|integer|min:0',
            'city' => 'required|string',
            'area_name' => 'required|string',
            'street' => 'required|string',
            'building' => 'required|string',
            'floor' => 'required|string',
            'property_number' => 'required|string',
            'lat' => 'required|numeric',
            'lng' => 'required|numeric',
            'phone' => 'required|string',
            'whatsapp' => 'required|string',
            'services' => 'required|array',
            'services.*.type' => 'required|in:sale,yearly_rent,monthly_rent,weekly_rent',
            'services.*.price' => 'required|numeric|min:0',
            'photos' => 'required|array|min:1',
            'photos.*' => 'required|image|max:5120',
            'status' => 'nullable|in:pending,approved,draft',
        ];
    }
}
