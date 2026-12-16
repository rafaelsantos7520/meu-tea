<?php

namespace App\Services;

use App\Models\Child;
use App\Models\Medication;
use Carbon\CarbonImmutable;
use Illuminate\Database\Eloquent\Collection;

class MedicationSummaryService
{
    /**
     * @return array{
     *     medications: Collection<int, Medication>,
     *     summary: array{taken_count: int, total_count: int, next_dose_time: ?string}
     * }
     */
    public function forDate(Child $child, CarbonImmutable $date): array
    {
        $dateString = $date->toDateString();

        $medications = $child->medications()
            ->where('is_active', true)
            ->with(['doses' => fn ($query) => $query->whereDate('dose_date', $dateString)])
            ->orderBy('scheduled_time')
            ->orderBy('id')
            ->get();

        $takenCount = 0;
        $nextDoseTime = null;

        foreach ($medications as $medication) {
            $taken = $medication->doses->isNotEmpty();
            $medication->setAttribute('taken_for_date', $taken);

            if ($taken) {
                $takenCount++;
            } elseif ($nextDoseTime === null) {
                $nextDoseTime = $medication->scheduled_time;
            }
        }

        return [
            'medications' => $medications,
            'summary' => [
                'taken_count' => $takenCount,
                'total_count' => $medications->count(),
                'next_dose_time' => $nextDoseTime,
            ],
        ];
    }
}
