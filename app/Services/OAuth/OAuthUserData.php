<?php

namespace App\Services\OAuth;

final readonly class OAuthUserData
{
    public function __construct(
        public string $provider,
        public string $oauthId,
        public string $email,
        public ?string $name = null,
        public ?string $avatarUrl = null,
    ) {}
}
