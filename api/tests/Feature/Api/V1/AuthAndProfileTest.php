<?php

namespace Tests\Feature\Api\V1;

use App\Enums\SupportLevel;
use App\Models\Article;
use App\Models\Child;
use App\Models\User;
use App\Services\OAuth\OAuthTokenVerifierInterface;
use App\Services\OAuth\OAuthUserData;
use Database\Seeders\ArticleSeeder;
use Illuminate\Auth\Notifications\ResetPassword;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Facades\Password;
use Laravel\Sanctum\Sanctum;
use Tests\TestCase;

class AuthAndProfileTest extends TestCase
{
    use RefreshDatabase;

    public function test_guardian_can_register_and_receives_sanctum_token(): void
    {
        $response = $this->postJson('/api/v1/auth/register', [
            'name' => 'Mariana Silva',
            'email' => 'Mariana@Email.com',
            'password' => 'secret1234',
            'device_name' => 'iPhone 15',
        ]);

        $response->assertCreated()
            ->assertJsonStructure([
                'user' => ['id', 'name', 'email', 'has_password', 'created_at'],
                'token',
            ])
            ->assertJsonPath('user.email', 'mariana@email.com')
            ->assertJsonPath('user.has_password', true);

        $this->assertDatabaseHas('users', [
            'email' => 'mariana@email.com',
            'name' => 'Mariana Silva',
        ]);
    }

    public function test_register_validates_duplicate_email_and_short_password(): void
    {
        User::factory()->create(['email' => 'mariana@email.com']);

        $response = $this->postJson('/api/v1/auth/register', [
            'name' => 'Mariana',
            'email' => 'mariana@email.com',
            'password' => '123',
        ]);

        $response->assertUnprocessable()
            ->assertJsonValidationErrors(['email', 'password']);
    }

    public function test_guardian_can_login_and_fails_with_invalid_credentials(): void
    {
        User::factory()->create([
            'email' => 'mariana@email.com',
            'password' => 'secret1234',
        ]);

        $badResponse = $this->postJson('/api/v1/auth/login', [
            'email' => 'mariana@email.com',
            'password' => 'wrong-pass',
        ]);

        $badResponse->assertUnprocessable()
            ->assertJsonValidationErrors(['email']);

        $okResponse = $this->postJson('/api/v1/auth/login', [
            'email' => 'mariana@email.com',
            'password' => 'secret1234',
        ]);

        $okResponse->assertOk()
            ->assertJsonStructure(['user' => ['id', 'name', 'email', 'children'], 'token']);
    }

    public function test_unauthenticated_api_request_returns_json_401_without_redirect(): void
    {
        $response = $this->get('/api/v1/me');

        $response->assertUnauthorized()
            ->assertHeader('content-type', 'application/json');
    }

    public function test_guardian_can_logout_and_current_token_is_revoked(): void
    {
        $user = User::factory()->create();
        $token = $user->createToken('mobile')->plainTextToken;

        $this->withToken($token)
            ->postJson('/api/v1/auth/logout')
            ->assertOk();

        $this->assertDatabaseCount('personal_access_tokens', 0);

        $this->app['auth']->forgetGuards();

        $this->withToken($token)
            ->getJson('/api/v1/me')
            ->assertUnauthorized();
    }

    public function test_oauth_google_creates_new_user_and_links_existing_user_on_repeat(): void
    {
        $this->app->bind(OAuthTokenVerifierInterface::class, fn () => new class implements OAuthTokenVerifierInterface
        {
            public function verify(string $provider, string $idToken): OAuthUserData
            {
                return new OAuthUserData(
                    provider: $provider,
                    oauthId: 'google-sub-123',
                    email: 'oauth.mae@email.com',
                    name: 'Camila Souza',
                    avatarUrl: 'https://example.com/avatar.png',
                );
            }
        });

        $first = $this->postJson('/api/v1/auth/oauth/google', [
            'id_token' => 'valid-google-token',
        ]);

        $first->assertOk()
            ->assertJsonPath('is_new_user', true)
            ->assertJsonPath('user.email', 'oauth.mae@email.com')
            ->assertJsonPath('user.oauth_provider', 'google')
            ->assertJsonPath('user.has_password', false);

        $second = $this->postJson('/api/v1/auth/oauth/google', [
            'id_token' => 'valid-google-token',
        ]);

        $second->assertOk()
            ->assertJsonPath('is_new_user', false);

        $this->assertDatabaseCount('users', 1);
    }

    public function test_oauth_apple_links_existing_account_with_same_email(): void
    {
        $existing = User::factory()->create([
            'email' => 'apple.mae@email.com',
        ]);

        $this->app->bind(OAuthTokenVerifierInterface::class, fn () => new class implements OAuthTokenVerifierInterface
        {
            public function verify(string $provider, string $idToken): OAuthUserData
            {
                return new OAuthUserData(
                    provider: $provider,
                    oauthId: 'apple-sub-999',
                    email: 'apple.mae@email.com',
                );
            }
        });

        $response = $this->postJson('/api/v1/auth/oauth/apple', [
            'id_token' => 'valid-apple-token',
            'name' => 'Fernanda',
        ]);

        $response->assertOk()
            ->assertJsonPath('is_new_user', false)
            ->assertJsonPath('user.id', $existing->id)
            ->assertJsonPath('user.oauth_provider', 'apple');
    }

    public function test_forgot_and_reset_password_flow(): void
    {
        Notification::fake();

        $user = User::factory()->create([
            'email' => 'mariana@email.com',
            'password' => 'old-password-123',
        ]);

        $this->postJson('/api/v1/auth/forgot-password', [
            'email' => 'mariana@email.com',
        ])->assertOk();

        Notification::assertSentTo($user, ResetPassword::class);

        $resetToken = Password::createToken($user);

        $this->postJson('/api/v1/auth/reset-password', [
            'email' => 'mariana@email.com',
            'token' => $resetToken,
            'password' => 'new-password-456',
            'password_confirmation' => 'new-password-456',
        ])->assertOk();

        $user->refresh();
        $this->assertTrue(Hash::check('new-password-456', (string) $user->password));

        $this->postJson('/api/v1/auth/login', [
            'email' => 'mariana@email.com',
            'password' => 'new-password-456',
        ])->assertOk();
    }

    public function test_me_profile_update_password_and_device_tokens(): void
    {
        $user = User::factory()->create([
            'name' => 'Mariana Oliveira',
            'email' => 'mariana@email.com',
            'password' => 'secret1234',
        ]);

        Child::query()->create([
            'user_id' => $user->id,
            'name' => 'Lucas Oliveira',
            'age_years' => 4,
            'weight_kg' => 16.50,
            'height_cm' => 104.0,
            'support_level' => SupportLevel::Level1,
        ]);

        Sanctum::actingAs($user);

        $this->getJson('/api/v1/me')
            ->assertOk()
            ->assertJsonPath('data.name', 'Mariana Oliveira')
            ->assertJsonPath('data.children.0.name', 'Lucas Oliveira')
            ->assertJsonPath('data.children.0.support_level', 'level_1');

        $this->putJson('/api/v1/me', [
            'name' => 'Mariana S. Oliveira',
            'email' => 'mariana.nova@email.com',
        ])->assertOk()
            ->assertJsonPath('data.name', 'Mariana S. Oliveira')
            ->assertJsonPath('data.email', 'mariana.nova@email.com');

        $this->putJson('/api/v1/me/password', [
            'current_password' => 'wrong-password',
            'password' => 'nova-senha-123',
            'password_confirmation' => 'nova-senha-123',
        ])->assertUnprocessable()
            ->assertJsonValidationErrors(['current_password']);

        $this->putJson('/api/v1/me/password', [
            'current_password' => 'secret1234',
            'password' => 'nova-senha-123',
            'password_confirmation' => 'nova-senha-123',
        ])->assertOk();

        $this->assertTrue(Hash::check('nova-senha-123', (string) $user->fresh()->password));

        $this->postJson('/api/v1/me/devices', [
            'platform' => 'android',
            'token' => 'ExponentPushToken[abc123]',
        ])->assertCreated()
            ->assertJsonPath('platform', 'android');

        $this->assertDatabaseHas('device_tokens', [
            'user_id' => $user->id,
            'token' => 'ExponentPushToken[abc123]',
        ]);

        $this->deleteJson('/api/v1/me/devices/ExponentPushToken[abc123]')
            ->assertOk();

        $this->assertDatabaseMissing('device_tokens', [
            'token' => 'ExponentPushToken[abc123]',
        ]);
    }

    public function test_article_seeder_populates_initial_tea_articles(): void
    {
        $this->seed(ArticleSeeder::class);
        $this->seed(ArticleSeeder::class);

        $this->assertSame(6, Article::query()->count());
        $this->assertDatabaseHas('articles', [
            'slug' => 'desconto-compra-carro-zero-pais-atipicos',
            'topic' => 'voce-sabia',
            'is_featured' => true,
        ]);
    }
}
