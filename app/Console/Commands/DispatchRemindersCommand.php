<?php

namespace App\Console\Commands;

use App\Enums\NotificationType;
use App\Models\AppNotification;
use App\Models\Appointment;
use App\Models\DeviceToken;
use App\Models\Medication;
use App\Services\AppCache;
use App\Services\ExpoPushService;
use Carbon\CarbonImmutable;
use Illuminate\Console\Command;

class DispatchRemindersCommand extends Command
{
    protected $signature = 'reminders:dispatch';

    protected $description = 'Gera lembretes de compromissos e medicações para os responsáveis.';

    public function handle(ExpoPushService $expoPush): int
    {
        $now = CarbonImmutable::now();
        $createdCount = 0;

        $createdCount += $this->dispatchAppointmentReminders($now, $expoPush);
        $createdCount += $this->dispatchMedicationReminders($now, $expoPush);

        $this->info("Lembretes gerados: {$createdCount}");

        return self::SUCCESS;
    }

    private function dispatchAppointmentReminders(CarbonImmutable $now, ExpoPushService $expoPush): int
    {
        $today = $now->toDateString();
        $dayOfWeek = $now->dayOfWeek;
        $created = 0;

        $appointments = Appointment::query()
            ->with('child')
            ->where(function ($query) use ($today, $dayOfWeek): void {
                $query->where(function ($q) use ($today): void {
                    $q->where('is_recurring', false)->whereDate('date', $today);
                })->orWhere(function ($q) use ($dayOfWeek): void {
                    $q->where('is_recurring', true)->where('day_of_week', $dayOfWeek);
                });
            })
            ->get();

        foreach ($appointments as $appointment) {
            if ($appointment->is_recurring) {
                if ($appointment->date !== null && $now->startOfDay()->lt($appointment->date->toImmutable()->startOfDay())) {
                    continue;
                }
                if ($appointment->ends_on !== null && $now->startOfDay()->gt($appointment->ends_on->toImmutable()->endOfDay())) {
                    continue;
                }
            }

            $scheduledAt = CarbonImmutable::parse("{$today} {$appointment->time}");
            $remindAt = $scheduledAt->subMinutes($appointment->reminder_minutes);

            if ($remindAt->format('Y-m-d H:i') !== $now->format('Y-m-d H:i')) {
                continue;
            }

            $dedupeKey = "appointment:{$appointment->id}:{$today}";
            $exists = AppNotification::query()
                ->where('user_id', $appointment->child->user_id)
                ->where('type', NotificationType::AppointmentReminder)
                ->where('data->dedupe_key', $dedupeKey)
                ->exists();

            if ($exists) {
                continue;
            }

            $notification = AppNotification::query()->create([
                'user_id' => $appointment->child->user_id,
                'child_id' => $appointment->child_id,
                'type' => NotificationType::AppointmentReminder,
                'title' => "{$appointment->title} às {$appointment->time}",
                'body' => $appointment->location_or_professional ?: 'Lembrete de compromisso agendado.',
                'data' => [
                    'dedupe_key' => $dedupeKey,
                    'appointment_id' => $appointment->id,
                    'occurrence_date' => $today,
                ],
            ]);

            AppCache::invalidateChild($appointment->child_id);
            $tokens = DeviceToken::query()->where('user_id', $appointment->child->user_id)->pluck('token')->all();
            $expoPush->sendToTokens($tokens, $notification->title, $notification->body, $notification->data ?? []);

            $created++;
        }

        return $created;
    }

    private function dispatchMedicationReminders(CarbonImmutable $now, ExpoPushService $expoPush): int
    {
        $today = $now->toDateString();
        $currentTime = $now->format('H:i');
        $created = 0;

        $medications = Medication::query()
            ->with('child')
            ->where('is_active', true)
            ->where('is_continuous', true)
            ->where('scheduled_time', $currentTime)
            ->get();

        foreach ($medications as $medication) {
            $dedupeKey = "medication:{$medication->id}:{$today}";
            $exists = AppNotification::query()
                ->where('user_id', $medication->child->user_id)
                ->where('type', NotificationType::MedicationReminder)
                ->where('data->dedupe_key', $dedupeKey)
                ->exists();

            if ($exists) {
                continue;
            }

            $bodyParts = array_filter([$medication->dosage, $medication->instructions]);

            $notification = AppNotification::query()->create([
                'user_id' => $medication->child->user_id,
                'child_id' => $medication->child_id,
                'type' => NotificationType::MedicationReminder,
                'title' => "{$medication->name} às {$medication->scheduled_time}",
                'body' => $bodyParts !== [] ? implode(' · ', $bodyParts) : 'Hora da medicação.',
                'data' => [
                    'dedupe_key' => $dedupeKey,
                    'medication_id' => $medication->id,
                    'dose_date' => $today,
                ],
            ]);

            AppCache::invalidateChild($medication->child_id);
            $tokens = DeviceToken::query()->where('user_id', $medication->child->user_id)->pluck('token')->all();
            $expoPush->sendToTokens($tokens, $notification->title, $notification->body, $notification->data ?? []);

            $created++;
        }

        return $created;
    }
}
