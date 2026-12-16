<?php

namespace Tests\Feature\Api\V1;

use App\Enums\SupportLevel;
use App\Models\Child;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Laravel\Sanctum\Sanctum;
use Tests\TestCase;

class ChildProfileTest extends TestCase
{
    use RefreshDatabase;

    public function test_guardian_can_create_list_update_and_delete_child_profile(): void
    {
        $user = User::factory()->create();
        Sanctum::actingAs($user);

        $created = $this->postJson('/api/v1/children', [
            'name' => 'Lucas Oliveira',
            'age_years' => 4,
            'weight_kg' => 16.5,
            'height_cm' => 104.0,
            'support_level' => SupportLevel::Level1->value,
        ]);

        $created->assertCreated()
            ->assertJsonPath('data.name', 'Lucas Oliveira')
            ->assertJsonPath('data.age_years', 4)
            ->assertJsonPath('data.weight_kg', 16.5)
            ->assertJsonPath('data.support_level', 'level_1');

        $childId = $created->json('data.id');

        $this->assertDatabaseHas('growth_records', [
            'child_id' => $childId,
            'weight_kg' => 16.5,
            'height_cm' => 104.0,
        ]);

        $this->getJson('/api/v1/children')
            ->assertOk()
            ->assertJsonCount(1, 'data');

        $this->putJson("/api/v1/children/{$childId}", [
            'name' => 'Lucas Oliveira',
            'weight_kg' => 17.0,
            'support_level' => SupportLevel::Level2->value,
        ])->assertOk()
            ->assertJsonPath('data.weight_kg', 17)
            ->assertJsonPath('data.support_level', 'level_2');

        $this->putJson("/api/v1/children/{$childId}/allergies", [
            'allergies' => ['Lactose', 'Corante amarelo'],
        ])->assertOk()
            ->assertJsonPath('data.allergies', ['Lactose', 'Corante amarelo']);

        $this->deleteJson("/api/v1/children/{$childId}")
            ->assertOk();

        $this->assertDatabaseMissing('children', ['id' => $childId]);
    }

    public function test_guardian_can_upload_child_photo_and_old_photo_is_replaced(): void
    {
        Storage::fake('public');

        $user = User::factory()->create();
        $child = Child::query()->create([
            'user_id' => $user->id,
            'name' => 'Lucas',
        ]);

        Sanctum::actingAs($user);

        $firstFile = UploadedFile::fake()->image('lucas-1.jpg');
        $first = $this->postJson("/api/v1/children/{$child->id}/photo", [
            'photo' => $firstFile,
        ])->assertOk();

        $firstPath = $child->fresh()->photo_path;
        $this->assertNotNull($firstPath);
        Storage::disk('public')->assertExists($firstPath);
        $this->assertNotNull($first->json('data.photo_url'));

        $secondFile = UploadedFile::fake()->image('lucas-2.png');
        $this->postJson("/api/v1/children/{$child->id}/photo", [
            'photo' => $secondFile,
        ])->assertOk();

        $secondPath = $child->fresh()->photo_path;
        Storage::disk('public')->assertMissing($firstPath);
        Storage::disk('public')->assertExists($secondPath);
    }

    public function test_guardian_cannot_access_another_users_child(): void
    {
        $owner = User::factory()->create();
        $other = User::factory()->create();

        $child = Child::query()->create([
            'user_id' => $owner->id,
            'name' => 'Lucas',
        ]);

        Sanctum::actingAs($other);

        $this->getJson("/api/v1/children/{$child->id}")->assertForbidden();
        $this->putJson("/api/v1/children/{$child->id}", ['name' => 'Hacked'])->assertForbidden();
        $this->deleteJson("/api/v1/children/{$child->id}")->assertForbidden();
    }
}
