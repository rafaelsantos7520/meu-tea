<?php

namespace App\Http\Requests\Api\V1\Health;

use App\Enums\DiaryCategory;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreDiaryEntryRequest extends FormRequest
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
            'entry_date' => ['required', 'date'],
            'category' => ['required', Rule::enum(DiaryCategory::class)],
            'content' => ['required', 'string', 'max:5000'],
        ];
    }
}
