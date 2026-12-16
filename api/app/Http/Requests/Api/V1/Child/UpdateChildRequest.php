<?php

namespace App\Http\Requests\Api\V1\Child;

use App\Enums\SupportLevel;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateChildRequest extends FormRequest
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
            'name' => ['sometimes', 'required', 'string', 'max:255'],
            'birth_date' => ['nullable', 'date', 'before_or_equal:today'],
            'age_years' => ['nullable', 'integer', 'min:0', 'max:120'],
            'weight_kg' => ['nullable', 'numeric', 'min:0.5', 'max:300'],
            'height_cm' => ['nullable', 'numeric', 'min:20', 'max:250'],
            'support_level' => ['nullable', Rule::enum(SupportLevel::class)],
            'allergies' => ['nullable', 'array'],
            'allergies.*' => ['string', 'max:120'],
        ];
    }
}
