<?php

namespace App\Services;

use App\Models\Appointment;
use App\Models\Child;
use Carbon\CarbonImmutable;
use Carbon\CarbonPeriod;

class AppointmentScheduleService
{
    /**
     * @return array{
     *     occurrences: list<array<string, mixed>>,
     *     days_with_appointments: array<string, list<string>>
     * }
     */
    public function forRange(Child $child, CarbonImmutable $start, CarbonImmutable $end): array
    {
        $startDate = $start->startOfDay();
        $endDate = $end->startOfDay();

        $appointments = $child->appointments()
            ->where(function ($query) use ($startDate, $endDate): void {
                $query->where('is_recurring', true)
                    ->orWhere(function ($q) use ($startDate, $endDate): void {
                        $q->where('is_recurring', false)
                            ->whereBetween('date', [$startDate->toDateString(), $endDate->toDateString()]);
                    });
            })
            ->get();

        $occurrences = [];
        $daysWithAppointments = [];

        foreach (CarbonPeriod::create($startDate, $endDate) as $day) {
            $dateStr = $day->format('Y-m-d');
            $dayOfWeek = $day->dayOfWeek;

            foreach ($appointments as $appointment) {
                if (! $this->matchesDay($appointment, $dateStr, $dayOfWeek, $day->toImmutable())) {
                    continue;
                }

                $occurrences[] = $this->formatOccurrence($appointment, $dateStr);
                $category = $appointment->category->value;
                $daysWithAppointments[$dateStr] ??= [];
                if (! in_array($category, $daysWithAppointments[$dateStr], true)) {
                    $daysWithAppointments[$dateStr][] = $category;
                }
            }
        }

        usort($occurrences, static function (array $a, array $b): int {
            return [$a['occurrence_date'], $a['time'], $a['id']]
                <=> [$b['occurrence_date'], $b['time'], $b['id']];
        });

        return [
            'occurrences' => $occurrences,
            'days_with_appointments' => $daysWithAppointments,
        ];
    }

    private function matchesDay(Appointment $appointment, string $dateStr, int $dayOfWeek, CarbonImmutable $day): bool
    {
        if (! $appointment->is_recurring) {
            return $appointment->date?->toDateString() === $dateStr;
        }

        if ($appointment->day_of_week !== $dayOfWeek) {
            return false;
        }

        if ($appointment->date !== null && $day->lt($appointment->date->toImmutable()->startOfDay())) {
            return false;
        }

        if ($appointment->ends_on !== null && $day->gt($appointment->ends_on->toImmutable()->endOfDay())) {
            return false;
        }

        return true;
    }

    /**
     * @return array<string, mixed>
     */
    private function formatOccurrence(Appointment $appointment, string $dateStr): array
    {
        return [
            'id' => $appointment->id,
            'child_id' => $appointment->child_id,
            'category' => $appointment->category->value,
            'title' => $appointment->title,
            'is_recurring' => $appointment->is_recurring,
            'day_of_week' => $appointment->day_of_week,
            'occurrence_date' => $dateStr,
            'date' => $appointment->date?->toDateString(),
            'ends_on' => $appointment->ends_on?->toDateString(),
            'time' => $appointment->time,
            'reminder_minutes' => $appointment->reminder_minutes,
            'location_or_professional' => $appointment->location_or_professional,
            'notes' => $appointment->notes,
        ];
    }
}
