<?php

namespace App\Http\Requests\ServiceRequest;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateServiceRequestRequest extends FormRequest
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
            'status' => ['nullable', Rule::in(['pending', 'in_progress', 'completed'])],
            'department_id' => ['nullable', 'uuid', 'exists:departments,id'],
            'assigned_staff_id' => ['nullable', 'uuid', 'exists:users,id'],
            'is_urgent' => ['nullable', 'boolean'],
            'description' => ['nullable', 'string', 'min:3', 'max:2000'],
            'guest_details' => ['nullable', 'string', 'max:500'],
            'status_notes' => ['nullable', 'string', 'max:500'],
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
            'status.in' => 'Status must be one of: pending, in_progress, completed',
            'department_id.uuid' => 'Department ID must be a valid UUID',
            'department_id.exists' => 'Department not found',
            'assigned_staff_id.uuid' => 'Staff ID must be a valid UUID',
            'assigned_staff_id.exists' => 'Staff user not found',
            'is_urgent.boolean' => 'Urgent flag must be a boolean',
            'description.min' => 'Description must be at least 3 characters',
            'description.max' => 'Description must not exceed 2000 characters',
            'guest_details.max' => 'Guest details must not exceed 500 characters',
            'status_notes.max' => 'Status notes must not exceed 500 characters',
        ];
    }

    /**
     * Prepare the data for validation.
     */
    protected function prepareForValidation(): void
    {
        // Convert string booleans to actual booleans
        if ($this->has('is_urgent')) {
            $this->merge([
                'is_urgent' => filter_var($this->input('is_urgent'), FILTER_VALIDATE_BOOLEAN),
            ]);
        }
    }
}
