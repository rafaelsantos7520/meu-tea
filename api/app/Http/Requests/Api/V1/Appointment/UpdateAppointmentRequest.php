<?php

namespace App\Http\Requests\Api\V1\Appointment;

use App\Enums\AppointmentCategory;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateAppointmentRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    protected function prepareForValidation(): void
    {
        if (! $this->has('is_recurring')) {
            $this->merge(['is_recurring' => false]);
        }
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'category' => ['required', Rule::enum(AppointmentCategory::class)],
            'title' => ['required', 'string', 'max:255'],
            'is_recurring' => ['required', 'boolean'],
            'day_of_week' => ['required_if:is_recurring,true', 'nullable', 'integer', 'between:0,6'],
            'date' => ['required_if:is_recurring,false', 'nullable', 'date'],
            'ends_on' => ['nullable', 'date', 'after_or_equal:date'],
            'time' => ['required', 'date_format:H:i'],
            'reminder_minutes' => ['sometimes', 'integer', Rule::in([15, 30, 60, 1440])],
            'location_or_professional' => ['nullable', 'string', 'max:255'],
            'notes' => ['nullable', 'string', 'max:2000'],
        ];
    }
}
