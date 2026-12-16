<?php

namespace App\Http\Requests\Api\V1\Child;

use Illuminate\Foundation\Http\FormRequest;

class UpdateAllergiesRequest extends FormRequest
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
            'allergies' => ['present', 'array'],
            'allergies.*' => ['string', 'max:120'],
        ];
    }
}
