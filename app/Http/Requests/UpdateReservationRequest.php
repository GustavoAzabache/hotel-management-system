<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateReservationRequest extends FormRequest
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
            'reservation' => 'array|required',
            'reservation.start_date' => 'string|required',
            'reservation.end_date' => 'string|required',
            'reservation.room' => 'integer|required|max_digits:3',
            'client' => 'array|required',
            'client.dni' => 'string|required|max_digits:8',
            'client.name' => 'string|required',
            'client.last_name' => 'string|required',
        ];
    }
}
