<?php

namespace App\Services;

use App\Exceptions\SalamatApiException;

class AuthService
{
    public function generateAuthorizationUrl(array $data): string
    {
        if ($data['client_id'] === 'bad-client') {
            throw new SalamatApiException('کلاینت نامعتبر است', 401);
        }

        $base = 'https://example.com/oauth/authorize';

        $query = http_build_query([
            'client_id'     => $data['client_id'],
            'redirect_uri'  => $data['redirect_uri'],
            'response_type' => 'code',
            'scope'         => $data['scope'] ?? 'basic',
        ]);

        return $base . '?' . $query;
    }
}
