<?php

namespace App\Http\Requests\Api\V1\Health;

use Illuminate\Foundation\Http\FormRequest;

class StoreGrowthRecordRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'recorded_at' => ['required', 'date'],
            'weight_kg' => ['required_without:height_cm', 'nullable', 'numeric', 'min:0.5', 'max:300'],
            'height_cm' => ['required_without:weight_kg', 'nullable', 'numeric', 'min:20', 'max:250'],
            'notes' => ['nullable', 'string', 'max:1000'],
        ];
    }
}
