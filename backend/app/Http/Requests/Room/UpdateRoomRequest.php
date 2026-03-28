<?php

namespace App\Http\Requests\Room;

use Illuminate\Foundation\Http\FormRequest;

class UpdateRoomRequest extends FormRequest
{
    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'room_number' => ['sometimes', 'string', 'max:50'],
            'floor' => ['nullable', 'integer'],
            'is_active' => ['boolean'], // ROOM-04: support activation/deactivation
        ];
    }
}
