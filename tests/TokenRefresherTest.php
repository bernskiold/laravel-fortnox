<?php

use BernskioldMedia\Fortnox\Data\StoredToken;
use BernskioldMedia\Fortnox\FortnoxClient;
use BernskioldMedia\Fortnox\Socialite\FortnoxSocialiteProvider;
use BernskioldMedia\Fortnox\TokenRefresher;
use BernskioldMedia\Fortnox\TokenStorage\CacheTokenStorage;
use BernskioldMedia\Fortnox\TokenStorage\LaravelSettingsStorage;
use GuzzleHttp\Client;
use GuzzleHttp\Handler\MockHandler;
use GuzzleHttp\HandlerStack;
use GuzzleHttp\Middleware;
use GuzzleHttp\Psr7\Response;
use Illuminate\Support\Facades\Cache;

function storeFortnoxToken(string $token, int $minutes): void
{
    Cache::put('fortnox.token', (new StoredToken($token, "{$token}-refresh", now()->addMinutes($minutes)))->toArray());
}

beforeEach(function () {
    config()->set(['fortnox.client_id' => 'id', 'fortnox.client_secret' => 'secret']);

    $this->renewals = [];
    $this->onRenewal = fn () => null;
    $handler = HandlerStack::create(new MockHandler(array_fill(0, 3, function () {
        ($this->onRenewal)();

        return new Response(200, [], json_encode(['access_token' => 'new', 'refresh_token' => 'new-refresh', 'expires_in' => 3600]));
    })));
    $handler->push(Middleware::history($this->renewals));
    FortnoxSocialiteProvider::resolve()->setHttpClient(new Client(['handler' => $handler]));
});

it('renews a token about to expire while no other process can', function () {
    storeFortnoxToken('old', 4);
    $otherGotLock = null;
    $this->onRenewal = function () use (&$otherGotLock) {
        $otherGotLock = Cache::lock('fortnox:refresh-token', 60)->get();
    };

    expect(app(TokenRefresher::class)->validToken()->token)->toBe('new')
        ->and((new CacheTokenStorage())->getToken()->refreshToken)->toBe('new-refresh')
        ->and($this->renewals)->toHaveCount(1)
        ->and((string) $this->renewals[0]['request']->getBody())->toContain('refresh_token=old-refresh')
        ->and($otherGotLock)->toBeFalse();
});

it('uses the token another process renewed while it waited', function () {
    storeFortnoxToken('old', 4);
    $seen = [];
    // The first read sees the old token, and the one inside the lock the new one.
    $this->app->bind(CacheTokenStorage::class, function () use (&$seen) {
        return new class ($seen) extends CacheTokenStorage {
            public function __construct(protected array &$seen)
            {
                parent::__construct();
            }

            public function getToken(): ?StoredToken
            {
                $this->seen[] = $token = parent::getToken();
                storeFortnoxToken('theirs', 60);

                return $token;
            }
        };
    });

    expect(app(TokenRefresher::class)->validToken()->token)->toBe('theirs')
        ->and($seen)->toHaveCount(2)
        ->and($this->renewals)->toBeEmpty();
});

it('leaves a valid token unless forced', function () {
    storeFortnoxToken('valid', 6);

    expect(app(TokenRefresher::class)->validToken()->token)->toBe('valid');
    $this->artisan('fortnox:refresh-access-token')->assertSuccessful();
    expect($this->renewals)->toBeEmpty();

    $this->artisan('fortnox:refresh-access-token', ['--force' => true])->assertSuccessful();
    expect($this->renewals)->toHaveCount(1)
        ->and((new CacheTokenStorage())->getToken()->token)->toBe('new');
});

it('renews the token for the API client', function () {
    storeFortnoxToken('old', -10);

    expect(app(FortnoxClient::class)->request->getOptions()['headers']['Authorization'])->toBe('Bearer new');
});

it('sees a token that another process stored in the settings', function () {
    $stored = (new StoredToken('old', 'r', now()->addMinute()))->serialize();
    $this->app->scoped('test-settings', function () use (&$stored) {
        return (object) ['fortnox' => $stored];
    });
    config()->set('fortnox.provider_configuration.laravel_settings', ['settings_class' => 'test-settings', 'setting_name' => 'fortnox']);
    $storage = new LaravelSettingsStorage();

    expect($storage->getToken()->token)->toBe('old');
    $stored = (new StoredToken('theirs', 'r', now()->addHour()))->serialize();
    expect($storage->getToken()->token)->toBe('theirs');
});
