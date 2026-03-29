<?php

namespace App\Http\Requests\Chat;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Contracts\Validation\Validator;
use Illuminate\Http\JsonResponse;

class SendMessageRequest extends FormRequest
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
     */
    public function rules(): array
    {
        return [
            'conversation_id' => 'required|uuid|exists:conversations,id',
            'content' => 'required|string|max:2000',
            'sender_type' => 'sometimes|in:guest,staff',
            'sender_id' => 'sometimes|uuid|exists:users,id',
        ];
    }

    /**
     * Get custom messages for validator errors.
     */
    public function messages(): array
    {
        return [
            'conversation_id.required' => 'Conversation ID is required',
            'conversation_id.uuid' => 'Invalid conversation ID format',
            'conversation_id.exists' => 'Conversation not found',
            'content.required' => 'Message content is required',
            'content.max' => 'Message content must not exceed 2000 characters',
            'sender_type.in' => 'Sender type must be either guest or staff',
        ];
    }

    /**
     * Handle a failed validation attempt.
     */
    protected function failedValidation(Validator $validator): JsonResponse
    {
        return response()->json([
            'error' => 'Validation failed',
            'messages' => $validator->errors(),
        ], 422);
    }
}
