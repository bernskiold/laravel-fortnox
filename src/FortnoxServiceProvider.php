<?php

namespace BernskioldMedia\Fortnox;

use BernskioldMedia\Fortnox\Commands\ListenForEvents;
use BernskioldMedia\Fortnox\Commands\RefreshFortnoxAccessToken;
use BernskioldMedia\Fortnox\Contracts\TokenStorage;
use BernskioldMedia\Fortnox\Exceptions\InvalidConfiguration;
use BernskioldMedia\Fortnox\Socialite\FortnoxSocialiteProvider;

use function config;

use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Support\Arr;
use Laravel\Socialite\Facades\Socialite;
use RateLimiter;
use Spatie\LaravelPackageTools\Commands\InstallCommand;
use Spatie\LaravelPackageTools\Package;
use Spatie\LaravelPackageTools\PackageServiceProvider;

use function url;

class FortnoxServiceProvider extends PackageServiceProvider
{
    public function configurePackage(Package $package): void
    {
        $package
            ->name('laravel-fortnox')
            ->hasRoute('web')
            ->hasConfigFile()
            ->hasCommands(RefreshFortnoxAccessToken::class, ListenForEvents::class)
            ->hasInstallCommand(function (InstallCommand $command) {
                $command
                    ->publishConfigFile()
                    ->askToStarRepoOnGitHub('bernskioldmedia/laravel-fortnox');
            });
    }

    public function bootingPackage()
    {
        Socialite::extend('fortnox', function ($app) {
            $config = Arr::get($app, 'config.fortnox');

            // Laravel 13 rebinds extend() callbacks to the manager, so $this is not the provider here.
            FortnoxServiceProvider::protectAgainstInvalidConfiguration($config);

            return Socialite::buildProvider(FortnoxSocialiteProvider::class, [
                'client_id' => Arr::get($config, 'client_id'),
                'client_secret' => Arr::get($config, 'client_secret'),
                'redirect' => url(Arr::get($config, 'routes.oauth.callback')),
            ]);
        });

        RateLimiter::for('fortnox', fn () => Limit::perSecond(25, 5));
    }

    public function registeringPackage()
    {

        $this->app->bind(FortnoxClient::class, function () {
            $this->protectAgainstInvalidConfiguration(config('fortnox'));

            /**
             * @var TokenStorage $tokenStorage
             */
            $tokenStorage = app(config('fortnox.storage_provider'));
            $storedToken = $tokenStorage->getToken();

            // Auto-refresh token if expired or expiring soon
            if ($storedToken && now()->addMinutes(5)->greaterThan($storedToken->expiresAt)) {
                $newToken = FortnoxSocialiteProvider::resolve()->refreshToken($storedToken->refreshToken);
                $tokenStorage->storeToken($newToken);
                $storedToken = $tokenStorage->getToken();
            }

            return (new FortnoxClient(
                accessToken: $storedToken->token,
                baseUrl: config('fortnox.base_url'),
            ));
        });

        $this->app->bind(Fortnox::class, function () {
            $this->protectAgainstInvalidConfiguration(config('fortnox'));
            $client = app(FortnoxClient::class);

            return new Fortnox($client);
        });

        $this->app->alias(Fortnox::class, 'laravel-fortnox');
    }

    public static function protectAgainstInvalidConfiguration(array $config): void
    {
        if (empty($config['storage_provider'])) {
            throw InvalidConfiguration::missingStorageProvider();
        }

        if (empty($config['client_id'])) {
            throw InvalidConfiguration::missingClientId();
        }

        if (empty($config['client_secret'])) {
            throw InvalidConfiguration::missingClientSecret();
        }

        if (empty($config['base_url'])) {
            throw InvalidConfiguration::missingBaseUrl();
        }
    }
}
