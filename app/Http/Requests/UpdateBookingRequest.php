<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateBookingRequest extends FormRequest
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
            'property_id'=>'required|exists:properties,id',
            'start_date'=>'required|date',
            'end_date'=>'required|date|after:start_date',
            'guests'=>'integer|min:1',
            'total_price'=>'required|numeric',
            'status'=>'in pending,confirmed,cancelled'
        ];
    }
}
