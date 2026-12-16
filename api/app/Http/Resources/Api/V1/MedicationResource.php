<?php

namespace App\Http\Resources\Api\V1;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/** @mixin \App\Models\Medication */
class MedicationResource extends JsonResource
{
    /**
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        $taken = $this->getAttribute('taken_for_date');

        if ($taken === null && $this->relationLoaded('doses')) {
            $taken = $this->doses->isNotEmpty();
        }

        return [
            'id' => $this->id,
            'child_id' => $this->child_id,
            'name' => $this->name,
            'dosage' => $this->dosage,
            'scheduled_time' => $this->scheduled_time,
            'is_continuous' => $this->is_continuous,
            'instructions' => $this->instructions,
            'is_active' => $this->is_active,
            'taken_today' => (bool) ($taken ?? false),
            'created_at' => $this->created_at?->toIso8601String(),
        ];
    }
}
