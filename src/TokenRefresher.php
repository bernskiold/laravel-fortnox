<?php

namespace BernskioldMedia\Fortnox;

use function app;

use BernskioldMedia\Fortnox\Contracts\TokenStorage;
use BernskioldMedia\Fortnox\Data\StoredToken;
use BernskioldMedia\Fortnox\Socialite\FortnoxSocialiteProvider;

use function config;

use Illuminate\Support\Facades\Cache;

/**
 * Renews the access token, one process at a time. Fortnox replaces the refresh
 * token at every renewal, so two at once would leave one with a used token.
 */
class TokenRefresher
{
    /**
     * The stored token, renewed first if it is about to expire. Null when
     * Fortnox is not connected.
     */
    public function validToken(): ?StoredToken
    {
        $token = $this->storage()->getToken();

        return $token?->expiresSoon() ? $this->refresh() : $token;
    }

    /**
     * @param  bool  $force  Renew the token even if it is still valid.
     */
    public function refresh(bool $force = false): ?StoredToken
    {
        return Cache::lock('fortnox:refresh-token', 60)->block(30, function () use ($force): ?StoredToken {
            $token = $this->storage()->getToken();

            // Another process may have renewed it while this one waited.
            if ($token === null || (! $force && ! $token->expiresSoon())) {
                return $token;
            }

            $this->storage()->storeToken(FortnoxSocialiteProvider::resolve()->refreshToken($token->refreshToken));

            return $this->storage()->getToken();
        });
    }

    protected function storage(): TokenStorage
    {
        return app(config('fortnox.storage_provider'));
    }
}
