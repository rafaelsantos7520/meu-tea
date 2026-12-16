<?php

namespace App\Providers;

use App\Models\User;
use App\Services\OAuth\OAuthTokenVerifier;
use App\Services\OAuth\OAuthTokenVerifierInterface;
use Illuminate\Auth\Notifications\ResetPassword;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        $this->app->bind(OAuthTokenVerifierInterface::class, OAuthTokenVerifier::class);
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        ResetPassword::createUrlUsing(function (User $user, string $token): string {
            $baseUrl = rtrim((string) config('app.url'), '/');

            return "{$baseUrl}/reset-password?token={$token}&email=".urlencode($user->email);
        });
    }
}
