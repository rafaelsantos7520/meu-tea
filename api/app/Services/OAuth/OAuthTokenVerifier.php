<?php

namespace App\Services\OAuth;

use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use Illuminate\Validation\ValidationException;

class OAuthTokenVerifier implements OAuthTokenVerifierInterface
{
    public function verify(string $provider, string $idToken): OAuthUserData
    {
        return match ($provider) {
            'google' => $this->verifyGoogle($idToken),
            'apple' => $this->verifyApple($idToken),
            default => throw ValidationException::withMessages([
                'provider' => ['Provedor OAuth não suportado.'],
            ]),
        };
    }

    private function verifyGoogle(string $idToken): OAuthUserData
    {
        $response = Http::timeout(10)->get('https://oauth2.googleapis.com/tokeninfo', [
            'id_token' => $idToken,
        ]);

        if (! $response->successful()) {
            throw ValidationException::withMessages([
                'id_token' => ['Token do Google inválido ou expirado.'],
            ]);
        }

        $payload = $response->json();
        $allowedClientIds = config('services.google_oauth.client_ids', []);

        if ($allowedClientIds !== [] && ! in_array($payload['aud'] ?? null, $allowedClientIds, true)) {
            throw ValidationException::withMessages([
                'id_token' => ['O token do Google não pertence a este aplicativo.'],
            ]);
        }

        $emailVerified = filter_var($payload['email_verified'] ?? false, FILTER_VALIDATE_BOOLEAN);

        if (! $emailVerified || empty($payload['sub']) || empty($payload['email'])) {
            throw ValidationException::withMessages([
                'id_token' => ['Não foi possível validar o e-mail da conta Google.'],
            ]);
        }

        return new OAuthUserData(
            provider: 'google',
            oauthId: (string) $payload['sub'],
            email: strtolower(trim((string) $payload['email'])),
            name: isset($payload['name']) ? (string) $payload['name'] : null,
            avatarUrl: isset($payload['picture']) ? (string) $payload['picture'] : null,
        );
    }

    private function verifyApple(string $idToken): OAuthUserData
    {
        $parts = explode('.', $idToken);
        if (count($parts) !== 3) {
            throw ValidationException::withMessages([
                'id_token' => ['Token da Apple malformado.'],
            ]);
        }

        [$encodedHeader, $encodedPayload, $encodedSignature] = $parts;
        $header = json_decode($this->base64UrlDecode($encodedHeader), true);
        $payload = json_decode($this->base64UrlDecode($encodedPayload), true);
        $signature = $this->base64UrlDecode($encodedSignature);

        if (! is_array($header) || ! is_array($payload) || $signature === '') {
            throw ValidationException::withMessages([
                'id_token' => ['Não foi possível decodificar o token da Apple.'],
            ]);
        }

        $kid = $header['kid'] ?? null;
        $alg = $header['alg'] ?? null;

        if (! $kid || $alg !== 'RS256') {
            throw ValidationException::withMessages([
                'id_token' => ['Cabeçalho do token da Apple inválido.'],
            ]);
        }

        $jwk = $this->findAppleJwk((string) $kid);
        if (! $jwk) {
            throw ValidationException::withMessages([
                'id_token' => ['Chave pública da Apple não encontrada.'],
            ]);
        }

        $pem = $this->jwkToPem($jwk);
        $verified = openssl_verify("{$encodedHeader}.{$encodedPayload}", $signature, $pem, OPENSSL_ALGO_SHA256);

        if ($verified !== 1) {
            throw ValidationException::withMessages([
                'id_token' => ['Assinatura do token da Apple inválida.'],
            ]);
        }

        if (($payload['iss'] ?? null) !== 'https://appleid.apple.com' || ($payload['exp'] ?? 0) < time()) {
            throw ValidationException::withMessages([
                'id_token' => ['Token da Apple expirado ou emissor inválido.'],
            ]);
        }

        $expectedAudience = config('services.apple_oauth.client_id');
        if ($expectedAudience && ($payload['aud'] ?? null) !== $expectedAudience) {
            throw ValidationException::withMessages([
                'id_token' => ['O token da Apple não pertence a este aplicativo.'],
            ]);
        }

        if (empty($payload['sub']) || empty($payload['email'])) {
            throw ValidationException::withMessages([
                'id_token' => ['Dados obrigatórios ausentes no token da Apple.'],
            ]);
        }

        return new OAuthUserData(
            provider: 'apple',
            oauthId: (string) $payload['sub'],
            email: strtolower(trim((string) $payload['email'])),
        );
    }

    /**
     * @return array<string, mixed>|null
     */
    private function findAppleJwk(string $kid): ?array
    {
        $keys = Cache::remember('apple_oauth_jwks', now()->addHours(6), function (): array {
            $response = Http::timeout(10)->get('https://appleid.apple.com/auth/keys');

            if (! $response->successful()) {
                return [];
            }

            return $response->json('keys', []);
        });

        foreach ($keys as $key) {
            if (($key['kid'] ?? null) === $kid) {
                return $key;
            }
        }

        return null;
    }

    /**
     * Convert an RSA JWK (n, e) to a PEM public key for openssl_verify.
     *
     * @param array<string, mixed> $jwk
     */
    private function jwkToPem(array $jwk): string
    {
        $modulus = $this->base64UrlDecode((string) ($jwk['n'] ?? ''));
        $exponent = $this->base64UrlDecode((string) ($jwk['e'] ?? ''));

        $modulus = "\x00".$modulus;
        $components = $this->asn1Sequence(
            $this->asn1Integer($modulus).$this->asn1Integer($exponent)
        );

        $rsaOid = "\x30\x0d\x06\x09\x2a\x86\x48\x86\xf7\x0d\x01\x01\x01\x05\x00";
        $bitString = "\x03".$this->asn1Length(strlen($components) + 1)."\x00".$components;
        $der = $this->asn1Sequence($rsaOid.$bitString);

        return "-----BEGIN PUBLIC KEY-----\n".chunk_split(base64_encode($der), 64, "\n")."-----END PUBLIC KEY-----\n";
    }

    private function asn1Sequence(string $content): string
    {
        return "\x30".$this->asn1Length(strlen($content)).$content;
    }

    private function asn1Integer(string $bytes): string
    {
        return "\x02".$this->asn1Length(strlen($bytes)).$bytes;
    }

    private function asn1Length(int $length): string
    {
        if ($length < 0x80) {
            return chr($length);
        }

        $encoded = ltrim(pack('N', $length), "\x00");

        return chr(0x80 | strlen($encoded)).$encoded;
    }

    private function base64UrlDecode(string $value): string
    {
        $padded = str_pad(strtr($value, '-_', '+/'), strlen($value) + (4 - strlen($value) % 4) % 4, '=');

        return base64_decode($padded, true) ?: '';
    }
}
