<?php

namespace App\Http\Requests\Api\V1\Health;

use Illuminate\Foundation\Http\FormRequest;

class ToggleDoseRequest extends FormRequest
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
            'date' => ['nullable', 'date'],
        ];
    }
}
