<?php

namespace App\Http\Requests\Api\V1\Child;

use Illuminate\Foundation\Http\FormRequest;

class UploadChildPhotoRequest extends FormRequest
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
            'photo' => ['required', 'image', 'max:5120'],
        ];
    }
}
