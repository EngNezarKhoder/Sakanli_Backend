<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdatePropertyRequest extends FormRequest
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
             'user_id'=>'required|exists:users,id',
                'property_type_id'=>'nullable|exists:property_type,id',
                'title'=>'required|string|max:40',
                'description'=>'nullable|string',
                'address'=>'nullable|string',
                'city'=>'nullable|string',
                'country'=>'nullable|string',
                'lat'=>'nullable|numeric',
                'lng'=>'nullable|numeric',
                'price'=>'required|numeric',
                'currency'=>'required|string|max:3',
                'for_rent'=>'boolean',
                'for_sale'=>'boolean',
                'bedrooms'=>'integer|min:1',
                'bathrooms'=>'integer|min:1',
                'guests'=>'integer|min:1',
                'status'=>'in:draft,published,archived',
        ];
    }
}
