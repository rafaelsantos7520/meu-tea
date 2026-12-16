<?php

namespace App\Http\Resources\Api\V1;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/** @mixin \App\Models\Appointment */
class AppointmentResource extends JsonResource
{
    /**
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'child_id' => $this->child_id,
            'category' => $this->category->value,
            'title' => $this->title,
            'is_recurring' => $this->is_recurring,
            'day_of_week' => $this->day_of_week,
            'date' => $this->date?->toDateString(),
            'ends_on' => $this->ends_on?->toDateString(),
            'time' => $this->time,
            'reminder_minutes' => $this->reminder_minutes,
            'location_or_professional' => $this->location_or_professional,
            'notes' => $this->notes,
            'created_at' => $this->created_at?->toIso8601String(),
        ];
    }
}
