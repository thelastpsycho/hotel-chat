<?php

namespace App\Http\Requests\ServiceRequest;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class CreateServiceRequestRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        // Guest requests are allowed, staff requests need hotel access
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
            'conversation_id' => ['required', 'uuid', 'exists:conversations,id'],
            'room_id' => ['required', 'uuid', 'exists:rooms,id'],
            'hotel_id' => ['required', 'uuid', 'exists:hotels,id'],
            'message_id' => ['nullable', 'uuid', 'exists:messages,id'],
            'description' => ['required', 'string', 'min:3', 'max:2000'],
            'guest_details' => ['nullable', 'string', 'max:500'],
        ];
    }

    /**
     * Get custom messages for validator errors.
     *
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'conversation_id.required' => 'Conversation ID is required',
            'conversation_id.uuid' => 'Conversation ID must be a valid UUID',
            'conversation_id.exists' => 'Conversation not found',
            'room_id.required' => 'Room ID is required',
            'room_id.uuid' => 'Room ID must be a valid UUID',
            'room_id.exists' => 'Room not found',
            'hotel_id.required' => 'Hotel ID is required',
            'hotel_id.uuid' => 'Hotel ID must be a valid UUID',
            'hotel_id.exists' => 'Hotel not found',
            'message_id.uuid' => 'Message ID must be a valid UUID',
            'message_id.exists' => 'Message not found',
            'description.required' => 'Description is required',
            'description.min' => 'Description must be at least 3 characters',
            'description.max' => 'Description must not exceed 2000 characters',
            'guest_details.max' => 'Guest details must not exceed 500 characters',
        ];
    }
}
