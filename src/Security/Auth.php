<?php

namespace App\Security;

class Auth
{
    private string $apiSecret;

    public function __construct(array $config)
    {
        $this->apiSecret = $config['security']['api_secret'] ?? '';
    }

    /**
     * Very simple symmetric token validation.
     *
     * Expected header:
     *   Authorization: Bearer <token>
     *
     * TODO (ADVANCED):
     * - Replace static comparison with an HMAC-based token.
     * - Or integrate a JWT library and validate expiration / issuer / audience.
     * - Extend this class to support asymmetric signatures (public/private keys).
     */
    public function checkAuthorization(): bool
    {
        $header = $this->getAuthorizationHeader();
        if (!$header || !str_starts_with($header, 'Bearer ')) {
            return false;
        }

        $token = trim(substr($header, 7));

        // In a real-world app, NEVER use a simple string comparison like this.
        // Use hash_equals() with a derived token or JWT claims.
        return $token !== '' && hash_equals($this->apiSecret, $token);
    }

    private function getAuthorizationHeader(): ?string
    {
        if (isset($_SERVER['HTTP_AUTHORIZATION'])) {
            return $_SERVER['HTTP_AUTHORIZATION'];
        }

        // Some servers (Apache + PHP-FPM) use this variable
        if (function_exists('apache_request_headers')) {
            $headers = apache_request_headers();
            foreach ($headers as $key => $value) {
                if (strtolower($key) === 'authorization') {
                    return $value;
                }
            }
        }

        return null;
    }
}


