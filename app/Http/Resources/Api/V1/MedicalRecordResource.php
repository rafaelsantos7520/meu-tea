<?php

namespace App\Http\Resources\Api\V1;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/** @mixin \App\Models\MedicalRecord */
class MedicalRecordResource extends JsonResource
{
    /**
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'child_id' => $this->child_id,
            'type' => $this->type->value,
            'title' => $this->title,
            'record_date' => $this->record_date->toDateString(),
            'location' => $this->location,
            'notes' => $this->notes,
            'has_file' => $this->file_path !== null,
            'file_name' => $this->file_name,
            'file_mime_type' => $this->file_mime_type,
            'file_size' => $this->file_size,
            'download_url' => $this->file_path !== null
                ? url("/api/v1/medical-records/{$this->id}/file")
                : null,
            'created_at' => $this->created_at?->toIso8601String(),
        ];
    }
}
