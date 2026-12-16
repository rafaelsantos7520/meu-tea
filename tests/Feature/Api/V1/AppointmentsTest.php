<?php

namespace Tests\Feature\Api\V1;

use App\Enums\AppointmentCategory;
use App\Models\Child;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Laravel\Sanctum\Sanctum;
use Tests\TestCase;

class AppointmentsTest extends TestCase
{
    use RefreshDatabase;

    public function test_recurring_therapy_and_one_off_appointments_expand_correctly_over_week(): void
    {
        $user = User::factory()->create();
        $child = Child::query()->create([
            'user_id' => $user->id,
            'name' => 'Lucas',
        ]);

        Sanctum::actingAs($user);

        // Recurring therapy every Tuesday (2) and Thursday (4)
        $therapy = $this->postJson("/api/v1/children/{$child->id}/appointments", [
            'category' => AppointmentCategory::Therapy->value,
            'title' => 'Fonoaudiologia',
            'is_recurring' => true,
            'day_of_week' => 2, // Tuesday
            'date' => '2026-12-01',
            'time' => '14:30',
            'reminder_minutes' => 30,
            'location_or_professional' => 'Dra. Camila Rocha · Sala 3',
        ])->assertCreated()
            ->assertJsonPath('data.is_recurring', true);

        // One-off consultation on Monday 2026-12-14
        $this->postJson("/api/v1/children/{$child->id}/appointments", [
            'category' => AppointmentCategory::Consultation->value,
            'title' => 'Neuropediatra',
            'is_recurring' => false,
            'date' => '2026-12-14',
            'time' => '09:30',
            'reminder_minutes' => 60,
            'location_or_professional' => 'Dr. Marcos Lima',
            'notes' => 'Levar exames anteriores',
        ])->assertCreated();

        // One-off exam outside range (2026-12-28)
        $this->postJson("/api/v1/children/{$child->id}/appointments", [
            'category' => AppointmentCategory::Exam->value,
            'title' => 'BERA',
            'is_recurring' => false,
            'date' => '2026-12-28',
            'time' => '08:00',
            'reminder_minutes' => 1440,
        ])->assertCreated();

        // Query week 2026-12-13 (Sun) .. 2026-12-19 (Sat)
        $response = $this->getJson("/api/v1/children/{$child->id}/appointments?start=2026-12-13&end=2026-12-19")
            ->assertOk()
            ->assertJsonCount(2, 'occurrences')
            ->assertJsonPath('occurrences.0.title', 'Neuropediatra')
            ->assertJsonPath('occurrences.0.occurrence_date', '2026-12-14')
            ->assertJsonPath('occurrences.1.title', 'Fonoaudiologia')
            ->assertJsonPath('occurrences.1.occurrence_date', '2026-12-15')
            ->assertJsonPath('days_with_appointments.2026-12-14', ['consultation'])
            ->assertJsonPath('days_with_appointments.2026-12-15', ['therapy']);

        $appointmentId = $therapy->json('data.id');

        // Update and delete
        $this->putJson("/api/v1/appointments/{$appointmentId}", [
            'category' => AppointmentCategory::Therapy->value,
            'title' => 'Fonoaudiologia ABA',
            'is_recurring' => true,
            'day_of_week' => 4, // Thursday
            'date' => '2026-12-01',
            'time' => '15:00',
            'reminder_minutes' => 15,
        ])->assertOk()
            ->assertJsonPath('data.title', 'Fonoaudiologia ABA');

        $this->deleteJson("/api/v1/appointments/{$appointmentId}")
            ->assertOk();

        $this->assertSoftDeleted('appointments', ['id' => $appointmentId]);
    }

    public function test_appointment_validation_enforces_category_and_recurrence_rules(): void
    {
        $user = User::factory()->create();
        $child = Child::query()->create([
            'user_id' => $user->id,
            'name' => 'Lucas',
        ]);

        Sanctum::actingAs($user);

        // Recurring without day_of_week
        $this->postJson("/api/v1/children/{$child->id}/appointments", [
            'category' => 'therapy',
            'title' => 'Psicologia',
            'is_recurring' => true,
            'time' => '10:00',
        ])->assertUnprocessable()
            ->assertJsonValidationErrors(['day_of_week']);

        // Non-recurring without date
        $this->postJson("/api/v1/children/{$child->id}/appointments", [
            'category' => 'exam',
            'title' => 'Audiometria',
            'is_recurring' => false,
            'time' => '10:00',
            'reminder_minutes' => 999,
        ])->assertUnprocessable()
            ->assertJsonValidationErrors(['date', 'reminder_minutes']);
    }

    public function test_other_user_cannot_modify_appointment(): void
    {
        $owner = User::factory()->create();
        $other = User::factory()->create();

        $child = Child::query()->create(['user_id' => $owner->id, 'name' => 'Lucas']);
        $appointment = $child->appointments()->create([
            'category' => AppointmentCategory::Therapy,
            'title' => 'Terapia Ocupacional',
            'is_recurring' => true,
            'day_of_week' => 3,
            'time' => '10:00',
            'reminder_minutes' => 30,
        ]);

        Sanctum::actingAs($other);

        $this->deleteJson("/api/v1/appointments/{$appointment->id}")->assertForbidden();
    }
}
