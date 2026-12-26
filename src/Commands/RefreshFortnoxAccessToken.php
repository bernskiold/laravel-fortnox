<?php

namespace BernskioldMedia\Fortnox\Commands;

use function app;

use BernskioldMedia\Fortnox\Contracts\TokenStorage;
use BernskioldMedia\Fortnox\TokenRefresher;

use function config;

use Illuminate\Console\Command;

class RefreshFortnoxAccessToken extends Command
{
    protected $signature = 'fortnox:refresh-access-token
                            {--force : Force the refresh of the access token, even if it is not expired.}';

    protected $description = 'Refresh the Fortnox access token.';

    public function handle()
    {
        /**
         * @var TokenStorage $storageProvider
         */
        $storageProvider = app(config('fortnox.storage_provider'));

        $token = $storageProvider->getToken();

        if (! $token) {
            $this->error('No access token found. Please authenticate with Fortnox first.');

            return self::FAILURE;
        }

        // Refresh if token expires within 5 minutes (or is already expired)
        if (! $token->expiresSoon() && ! $this->option('force')) {
            $this->info('Access token is still valid. No need to refresh. Use with --force to refresh anyway.');

            return self::SUCCESS;
        }

        app(TokenRefresher::class)->refresh((bool) $this->option('force'));

        $this->info('Access token refreshed successfully.');

        return self::SUCCESS;
    }
}
