<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Requests\Api\V1\Auth\OAuthLoginRequest;
use App\Http\Resources\Api\V1\UserResource;
use App\Models\User;
use App\Services\OAuth\OAuthTokenVerifierInterface;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Str;

class OAuthController extends Controller
{
    public function authenticate(
        OAuthLoginRequest $request,
        string $provider,
        OAuthTokenVerifierInterface $verifier
    ): JsonResponse {
        $data = $request->validated();
        $oauthUser = $verifier->verify($provider, $data['id_token']);

        $user = User::query()
            ->where('oauth_provider', $oauthUser->provider)
            ->where('oauth_id', $oauthUser->oauthId)
            ->first();

        $isNewUser = false;

        if (! $user) {
            $user = User::query()->where('email', $oauthUser->email)->first();

            if ($user) {
                $user->forceFill([
                    'oauth_provider' => $oauthUser->provider,
                    'oauth_id' => $oauthUser->oauthId,
                    'avatar_url' => $user->avatar_url ?: $oauthUser->avatarUrl,
                    'email_verified_at' => $user->email_verified_at ?? now(),
                ])->save();
            } else {
                $isNewUser = true;
                $fallbackName = Str::before($oauthUser->email, '@');

                $user = User::query()->create([
                    'name' => $oauthUser->name ?: ($data['name'] ?? $fallbackName),
                    'email' => $oauthUser->email,
                    'password' => null,
                    'avatar_url' => $oauthUser->avatarUrl,
                    'oauth_provider' => $oauthUser->provider,
                    'oauth_id' => $oauthUser->oauthId,
                ]);

                $user->forceFill(['email_verified_at' => now()])->save();
            }
        }

        $token = $user->createToken($data['device_name'] ?? "oauth-{$provider}")->plainTextToken;

        return response()->json([
            'user' => new UserResource($user->load('children')),
            'token' => $token,
            'is_new_user' => $isNewUser,
        ]);
    }
}
