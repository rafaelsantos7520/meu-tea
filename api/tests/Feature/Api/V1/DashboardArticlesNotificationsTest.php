<?php

namespace Tests\Feature\Api\V1;

use App\Enums\AppointmentCategory;
use App\Enums\MedicalRecordType;
use App\Enums\NotificationType;
use App\Models\AppNotification;
use App\Models\Article;
use App\Models\Child;
use App\Models\User;
use Carbon\CarbonImmutable;
use Database\Seeders\ArticleSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Laravel\Sanctum\Sanctum;
use Tests\TestCase;

class DashboardArticlesNotificationsTest extends TestCase
{
    use RefreshDatabase;

    public function test_dashboard_aggregates_daily_routine_for_child(): void
    {
        $this->seed(ArticleSeeder::class);

        $user = User::factory()->create();
        $child = Child::query()->create([
            'user_id' => $user->id,
            'name' => 'Lucas Oliveira',
            'weight_kg' => 16.5,
            'height_cm' => 104.0,
        ]);

        $today = CarbonImmutable::today();

        // Recurring appointment on today's day of week
        $child->appointments()->create([
            'category' => AppointmentCategory::Therapy,
            'title' => 'Fonoaudiologia',
            'is_recurring' => true,
            'day_of_week' => $today->dayOfWeek,
            'time' => '14:30',
            'reminder_minutes' => 30,
            'location_or_professional' => 'Dra. Camila Rocha · Sala 3',
        ]);

        // Two medications, one taken today
        $med1 = $child->medications()->create([
            'name' => 'Risperidona',
            'scheduled_time' => '08:00',
            'is_continuous' => true,
        ]);
        $med1->doses()->create([
            'dose_date' => $today->toDateString(),
            'taken_at' => now(),
        ]);

        $child->medications()->create([
            'name' => 'Melatonina',
            'scheduled_time' => '20:00',
            'is_continuous' => true,
        ]);

        // Medical record
        $child->medicalRecords()->create([
            'type' => MedicalRecordType::Exam,
            'title' => 'Audiometria',
            'record_date' => '2026-11-12',
        ]);

        // Unread notification
        AppNotification::query()->create([
            'user_id' => $user->id,
            'child_id' => $child->id,
            'type' => NotificationType::AppointmentReminder,
            'title' => 'Fonoaudiologia às 14:30',
            'body' => '30 min antes',
        ]);

        Sanctum::actingAs($user);

        $this->getJson("/api/v1/children/{$child->id}/dashboard")
            ->assertOk()
            ->assertJsonPath('child.name', 'Lucas Oliveira')
            ->assertJsonCount(1, 'appointments')
            ->assertJsonPath('appointments.0.title', 'Fonoaudiologia')
            ->assertJsonPath('medications_summary.taken_count', 1)
            ->assertJsonPath('medications_summary.total_count', 2)
            ->assertJsonPath('medications_summary.next_dose_time', '20:00')
            ->assertJsonPath('growth_summary.weight_kg', 16.5)
            ->assertJsonPath('growth_summary.height_cm', 104)
            ->assertJsonPath('growth_summary.medical_records_count', 1)
            ->assertJsonPath('unread_notifications_count', 1)
            ->assertJsonCount(3, 'featured_articles');
    }

    public function test_articles_filtering_and_bookmarking(): void
    {
        $this->seed(ArticleSeeder::class);

        $user = User::factory()->create();
        Sanctum::actingAs($user);

        $this->getJson('/api/v1/articles')
            ->assertOk()
            ->assertJsonCount(6, 'data');

        $this->getJson('/api/v1/articles?topic=direitos')
            ->assertOk()
            ->assertJsonCount(2, 'data');

        $article = Article::query()->firstOrFail();

        $this->postJson("/api/v1/articles/{$article->id}/bookmark")
            ->assertOk()
            ->assertJsonPath('is_bookmarked', true);

        $this->getJson('/api/v1/articles?bookmarked=1')
            ->assertOk()
            ->assertJsonCount(1, 'data')
            ->assertJsonPath('data.0.is_bookmarked', true);

        $this->getJson("/api/v1/articles/{$article->id}")
            ->assertOk()
            ->assertJsonPath('data.is_bookmarked', true);

        $this->deleteJson("/api/v1/articles/{$article->id}/bookmark")
            ->assertOk()
            ->assertJsonPath('is_bookmarked', false);
    }

    public function test_notifications_grouping_and_mark_read_actions(): void
    {
        $user = User::factory()->create();

        $todayNotification = AppNotification::query()->create([
            'user_id' => $user->id,
            'type' => NotificationType::MedicationReminder,
            'title' => 'Melatonina às 20:00',
            'body' => '1 gota · 30 min antes de dormir',
        ]);

        $yesterdayNotification = AppNotification::query()->create([
            'user_id' => $user->id,
            'type' => NotificationType::ArticlePublished,
            'title' => 'Novo guia sobre isenções TEA',
            'body' => 'Veja como funciona o desconto.',
        ]);
        $yesterdayNotification->forceFill(['created_at' => now()->subDay()])->save();

        Sanctum::actingAs($user);

        $this->getJson('/api/v1/notifications')
            ->assertOk()
            ->assertJsonPath('unread_count', 2)
            ->assertJsonCount(1, 'today')
            ->assertJsonCount(1, 'earlier');

        $this->postJson("/api/v1/notifications/{$todayNotification->id}/read")
            ->assertOk()
            ->assertJsonPath('data.is_read', true);

        $this->getJson('/api/v1/notifications')
            ->assertOk()
            ->assertJsonPath('unread_count', 1);

        $this->postJson('/api/v1/notifications/mark-all-read')
            ->assertOk()
            ->assertJsonPath('unread_count', 0);
    }

    public function test_reminders_dispatch_command_creates_deduplicated_notifications(): void
    {
        $now = CarbonImmutable::parse('2026-12-15 14:00:00');
        $this->travelTo($now);

        $user = User::factory()->create();
        $child = Child::query()->create(['user_id' => $user->id, 'name' => 'Lucas']);

        // Appointment at 14:30 with 30 min reminder -> triggers at 14:00
        $child->appointments()->create([
            'category' => AppointmentCategory::Therapy,
            'title' => 'Fonoaudiologia',
            'is_recurring' => true,
            'day_of_week' => $now->dayOfWeek,
            'time' => '14:30',
            'reminder_minutes' => 30,
            'location_or_professional' => 'Dra. Camila Rocha',
        ]);

        // Continuous medication at 14:00 -> triggers at 14:00
        $child->medications()->create([
            'name' => 'Vitamina D',
            'dosage' => '2 gotas',
            'scheduled_time' => '14:00',
            'is_continuous' => true,
            'is_active' => true,
        ]);

        $this->artisan('reminders:dispatch')->assertSuccessful();
        $this->artisan('reminders:dispatch')->assertSuccessful();

        $this->assertDatabaseCount('app_notifications', 2);
    }
}
