<?php

namespace Tests\Feature\Api\V1;

use App\Enums\DiaryCategory;
use App\Enums\MedicalRecordType;
use App\Models\Child;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Laravel\Sanctum\Sanctum;
use Tests\TestCase;

class HealthModuleTest extends TestCase
{
    use RefreshDatabase;

    public function test_medications_and_daily_dose_toggle_updates_progress_summary(): void
    {
        $user = User::factory()->create();
        $child = Child::query()->create(['user_id' => $user->id, 'name' => 'Lucas']);

        Sanctum::actingAs($user);

        $med1 = $this->postJson("/api/v1/children/{$child->id}/medications", [
            'name' => 'Risperidona 1 mg/ml',
            'dosage' => '0,5 ml',
            'scheduled_time' => '08:00',
            'is_continuous' => true,
            'instructions' => 'Após o café da manhã',
        ])->assertCreated();

        $med2 = $this->postJson("/api/v1/children/{$child->id}/medications", [
            'name' => 'Melatonina 3 mg',
            'dosage' => '1 gota',
            'scheduled_time' => '20:00',
            'is_continuous' => true,
            'instructions' => '30 min antes de dormir',
        ])->assertCreated();

        $date = '2026-12-15';

        $this->getJson("/api/v1/children/{$child->id}/medications?date={$date}")
            ->assertOk()
            ->assertJsonPath('summary.taken_count', 0)
            ->assertJsonPath('summary.total_count', 2)
            ->assertJsonPath('summary.next_dose_time', '08:00');

        // Mark first dose taken
        $this->postJson("/api/v1/medications/{$med1->json('data.id')}/doses/toggle", ['date' => $date])
            ->assertOk()
            ->assertJsonPath('taken', true)
            ->assertJsonPath('summary.taken_count', 1)
            ->assertJsonPath('summary.next_dose_time', '20:00');

        // Mark second dose taken
        $this->postJson("/api/v1/medications/{$med2->json('data.id')}/doses/toggle", ['date' => $date])
            ->assertOk()
            ->assertJsonPath('taken', true)
            ->assertJsonPath('summary.taken_count', 2)
            ->assertJsonPath('summary.next_dose_time', null);

        // Untoggle first dose
        $this->postJson("/api/v1/medications/{$med1->json('data.id')}/doses/toggle", ['date' => $date])
            ->assertOk()
            ->assertJsonPath('taken', false)
            ->assertJsonPath('summary.taken_count', 1)
            ->assertJsonPath('summary.next_dose_time', '08:00');
    }

    public function test_medical_record_upload_authorized_download_and_unauthorized_block(): void
    {
        Storage::fake('medical_records');

        $owner = User::factory()->create();
        $other = User::factory()->create();
        $child = Child::query()->create(['user_id' => $owner->id, 'name' => 'Lucas']);

        Sanctum::actingAs($owner);

        $pdf = UploadedFile::fake()->create('audiometria.pdf', 250, 'application/pdf');

        $created = $this->post("/api/v1/children/{$child->id}/medical-records", [
            'type' => MedicalRecordType::Exam->value,
            'title' => 'Audiometria Comportamental',
            'record_date' => '2026-11-12',
            'location' => 'Clínica Ouvir Bem',
            'notes' => 'Resultado normal',
            'file' => $pdf,
        ], ['Accept' => 'application/json']);

        $created->assertCreated()
            ->assertJsonPath('data.has_file', true)
            ->assertJsonPath('data.file_name', 'audiometria.pdf');

        $recordId = $created->json('data.id');
        $storedPath = $child->medicalRecords()->first()->file_path;
        Storage::disk('medical_records')->assertExists($storedPath);

        $this->get("/api/v1/medical-records/{$recordId}/file")
            ->assertOk();

        // Unauthorized user cannot download or delete
        Sanctum::actingAs($other);
        $this->getJson("/api/v1/medical-records/{$recordId}/file")->assertForbidden();
        $this->deleteJson("/api/v1/medical-records/{$recordId}")->assertForbidden();

        // Owner deletes record and file is removed
        Sanctum::actingAs($owner);
        $this->deleteJson("/api/v1/medical-records/{$recordId}")->assertOk();
        Storage::disk('medical_records')->assertMissing($storedPath);
    }

    public function test_growth_records_sync_child_metrics_and_diary_entries_filter_by_category(): void
    {
        $user = User::factory()->create();
        $child = Child::query()->create(['user_id' => $user->id, 'name' => 'Lucas']);

        Sanctum::actingAs($user);

        // Previous month growth
        $this->postJson("/api/v1/children/{$child->id}/growth", [
            'recorded_at' => now()->subMonth()->toDateString(),
            'weight_kg' => 16.1,
            'height_cm' => 103.0,
        ])->assertCreated();

        // Current month growth
        $this->postJson("/api/v1/children/{$child->id}/growth", [
            'recorded_at' => now()->toDateString(),
            'weight_kg' => 16.5,
            'height_cm' => 104.0,
        ])->assertCreated();

        $this->assertEquals(16.5, (float) $child->fresh()->weight_kg);
        $this->assertEquals(104.0, (float) $child->fresh()->height_cm);

        $this->getJson("/api/v1/children/{$child->id}/growth")
            ->assertOk()
            ->assertJsonPath('current.weight_kg', 16.5)
            ->assertJsonPath('current.weight_delta_month', 0.4)
            ->assertJsonCount(2, 'records');

        // Diary entries
        $entry1 = $this->postJson("/api/v1/children/{$child->id}/diary-entries", [
            'entry_date' => '2026-12-15',
            'category' => DiaryCategory::Communication->value,
            'content' => 'Hoje pediu água sem apontar pela primeira vez!',
        ])->assertCreated();

        $this->postJson("/api/v1/children/{$child->id}/diary-entries", [
            'entry_date' => '2026-12-10',
            'category' => DiaryCategory::Sleep->value,
            'content' => 'Dormiu às 20:40 sem acordar de madrugada.',
        ])->assertCreated();

        $this->getJson("/api/v1/children/{$child->id}/diary-entries?category=communication")
            ->assertOk()
            ->assertJsonCount(1, 'data')
            ->assertJsonPath('data.0.category', 'communication');

        $this->putJson("/api/v1/diary-entries/{$entry1->json('data.id')}", [
            'content' => 'Hoje pediu água falando claramente!',
        ])->assertOk()
            ->assertJsonPath('data.content', 'Hoje pediu água falando claramente!');

        $this->deleteJson("/api/v1/diary-entries/{$entry1->json('data.id')}")
            ->assertOk();
    }
}
