<?php

namespace Tests\Feature\Admin;

use App\Enums\ArticleTopic;
use App\Enums\NotificationType;
use App\Models\AppNotification;
use App\Models\Article;
use App\Models\Child;
use App\Models\DeviceToken;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class AdminPanelTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_is_redirected_to_admin_login(): void
    {
        $this->get('/admin')->assertRedirect('/admin/login');
    }

    public function test_non_admin_user_gets_403_on_admin_dashboard(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)
            ->get('/admin')
            ->assertForbidden();
    }

    public function test_non_admin_cannot_login_via_admin_login(): void
    {
        $user = User::factory()->create([
            'password' => 'secret123',
        ]);

        $this->post('/admin/login', [
            'email' => $user->email,
            'password' => 'secret123',
        ])->assertSessionHasErrors('email');

        $this->assertGuest();
    }

    public function test_admin_can_login_and_manage_articles_and_view_users(): void
    {
        $admin = User::factory()->create([
            'password' => 'admin1234',
        ]);
        $admin->forceFill(['is_admin' => true])->save();

        $guardian = User::factory()->create([
            'name' => 'Maria Silva',
            'email' => 'maria@example.com',
        ]);
        Child::query()->create([
            'user_id' => $guardian->id,
            'name' => 'Lucas',
        ]);

        $this->post('/admin/login', [
            'email' => $admin->email,
            'password' => 'admin1234',
        ])->assertRedirect('/admin');

        $this->get('/admin')
            ->assertOk()
            ->assertSee('Visão geral')
            ->assertSee('Maria Silva');

        // Create article
        $this->post('/admin/articles', [
            'title' => 'Rotina visual para crianças',
            'topic' => ArticleTopic::Treatments->value,
            'summary' => 'Como quadros visuais ajudam na previsibilidade.',
            'body' => 'Texto completo do artigo.',
            'key_points_text' => "Use figuras simples\nMantenha no campo de visão",
            'read_time_minutes' => 5,
            'is_published' => '1',
            'is_featured' => '1',
        ])->assertRedirect('/admin/articles');

        $article = Article::query()->where('title', 'Rotina visual para crianças')->firstOrFail();
        $this->assertSame(['Use figuras simples', 'Mantenha no campo de visão'], $article->key_points);
        $this->assertTrue($article->is_featured);
        $this->assertNotNull($article->published_at);

        // Edit article
        $this->put("/admin/articles/{$article->id}", [
            'title' => 'Rotina visual atualizada',
            'slug' => $article->slug,
            'topic' => ArticleTopic::DidYouKnow->value,
            'summary' => 'Resumo atualizado.',
            'read_time_minutes' => 6,
            'is_published' => '1',
        ])->assertRedirect('/admin/articles');

        $this->assertDatabaseHas('articles', [
            'id' => $article->id,
            'title' => 'Rotina visual atualizada',
            'is_featured' => false,
        ]);

        // List & view user
        $this->get('/admin/users?q=Maria')
            ->assertOk()
            ->assertSee('Maria Silva');

        $this->get("/admin/users/{$guardian->id}")
            ->assertOk()
            ->assertSee('Lucas');

        // Delete article
        $this->delete("/admin/articles/{$article->id}")
            ->assertRedirect('/admin/articles');

        $this->assertDatabaseMissing('articles', ['id' => $article->id]);
    }

    public function test_admin_promote_command_promotes_existing_user(): void
    {
        $user = User::factory()->create(['email' => 'rafael@example.com']);

        $this->artisan('admin:promote', ['email' => 'rafael@example.com'])
            ->assertSuccessful();

        $this->assertTrue($user->fresh()->is_admin);
    }

    public function test_admin_can_broadcast_notification_and_send_expo_push(): void
    {
        Http::fake([
            'https://exp.host/--/api/v2/push/send' => Http::response(['data' => [['status' => 'ok']]], 200),
        ]);

        $admin = User::factory()->create();
        $admin->forceFill(['is_admin' => true])->save();

        $guardian = User::factory()->create();
        DeviceToken::query()->create([
            'user_id' => $guardian->id,
            'platform' => 'android',
            'token' => 'ExponentPushToken[test-token-123]',
        ]);

        $this->actingAs($admin)
            ->post('/admin/notifications/broadcast', [
                'title' => 'Aviso importante',
                'body' => 'Confira as novidades do aplicativo.',
                'send_push' => '1',
            ])
            ->assertRedirect('/admin/notifications');

        $this->assertDatabaseHas('app_notifications', [
            'user_id' => $guardian->id,
            'type' => NotificationType::AdminBroadcast->value,
            'title' => 'Aviso importante',
        ]);

        Http::assertSent(fn ($request) => $request->url() === 'https://exp.host/--/api/v2/push/send'
            && $request->data()[0]['to'] === 'ExponentPushToken[test-token-123]');
    }

    public function test_internal_dispatch_reminders_endpoint_requires_valid_cron_secret(): void
    {
        config()->set('services.cron.secret', 'my-secret-123');

        $this->postJson('/api/v1/internal/dispatch-reminders')
            ->assertUnauthorized();

        $this->postJson('/api/v1/internal/dispatch-reminders', [], ['X-Cron-Secret' => 'wrong'])
            ->assertUnauthorized();

        $this->postJson('/api/v1/internal/dispatch-reminders', [], ['X-Cron-Secret' => 'my-secret-123'])
            ->assertOk()
            ->assertJson(['ok' => true]);
    }
}
