<?php

namespace App\Services\OAuth;

interface OAuthTokenVerifierInterface
{
    public function verify(string $provider, string $idToken): OAuthUserData;
}
