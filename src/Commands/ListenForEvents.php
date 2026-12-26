<?php

namespace BernskioldMedia\Fortnox\Commands;

use function app;

use BernskioldMedia\Fortnox\Contracts\EventOffsetStorage;
use BernskioldMedia\Fortnox\Contracts\TokenStorage;
use BernskioldMedia\Fortnox\Enums\EventTopic;
use BernskioldMedia\Fortnox\WebSocket\EventConnection;
use BernskioldMedia\Fortnox\WebSocket\EventFactory;

use function config;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Log;
use React\EventLoop\Loop;

use function report;

use Throwable;

/**
 * Keeps a WebSocket open to Fortnox and dispatches the matching event for
 * each change, such as CustomerUpdated. Runs until stopped, so a process monitor has to keep it alive.
 */
class ListenForEvents extends Command
{
    /** Present in the cache while the listener is connected. */
    protected const HEARTBEAT_KEY = 'fortnox.listener_heartbeat';

    /** Access tokens last an hour; reconnecting sooner always uses a valid one. */
    protected const RECONNECT_SECONDS = 50 * 60;

    protected const RETRY_SECONDS = 15;

    protected const PING_SECONDS = 30;

    /** How often an event is tried before it is skipped, so it does not block the ones after it. */
    protected const MAX_ATTEMPTS = 5;

    protected $signature = 'fortnox:listen';

    protected $description = 'Listen for changes in Fortnox and dispatch an event for each.';

    protected ?EventConnection $current = null;

    protected ?EventConnection $next = null;

    /** The last problem logged, so one that lasts is not logged at every retry. */
    protected ?string $lastProblem = null;

    /**
     * Whether a listener is connected to Fortnox right now, in any process
     * that shares the cache.
     */
    public static function isListening(): bool
    {
        return Cache::has(self::HEARTBEAT_KEY);
    }

    public function handle(): int
    {
        if (empty(config('fortnox.events.topics'))) {
            $this->error('No topics to listen to. Add them to fortnox.events.topics in the config.');

            return self::FAILURE;
        }

        if (extension_loaded('pcntl')) {
            foreach ([SIGTERM, SIGINT] as $signal) {
                Loop::addSignal($signal, function (): void {
                    Cache::forget(self::HEARTBEAT_KEY);
                    Loop::stop();
                });
            }
        }

        Loop::addPeriodicTimer(self::PING_SECONDS, function (): void {
            $this->next?->ping();
            $this->current?->ping();
            $this->beat();
        });
        Loop::addPeriodicTimer(self::RECONNECT_SECONDS, fn () => $this->connect());

        $this->connect();
        Loop::run();

        return self::SUCCESS;
    }

    /**
     * Opens a connection next to the current one, which closes once the new
     * one is subscribed. An event that reaches both is dispatched twice.
     */
    protected function connect(): void
    {
        if ($this->next) {
            return;
        }

        // Another process may have renewed the token since the last connection.
        app()->forgetScopedInstances();

        try {
            $token = $this->accessToken();
        } catch (Throwable $e) {
            report($e);
            $token = null;
        }

        if ($token === null) {
            $this->logProblem('No valid Fortnox connection. Trying again shortly.');
            $this->retry();

            return;
        }

        $offsets = $this->offsets()->getOffsets();

        $this->next = new EventConnection(
            url: config('fortnox.events.url'),
            clientSecret: config('fortnox.client_secret'),
            accessToken: $token,
            topics: collect(config('fortnox.events.topics'))
                ->map(fn (EventTopic|string $topic): string => $topic instanceof EventTopic ? $topic->value : $topic)
                ->mapWithKeys(fn (string $topic): array => [$topic => $offsets[$topic] ?? null])
                ->all(),
            onEvent: fn (object $message) => $this->dispatchEvent($message),
            onSubscribed: function (EventConnection $connection): void {
                $previous = $this->current;
                [$this->current, $this->next] = [$connection, null];
                $previous?->close('Replaced by a new connection');
                $this->lastProblem = null;
                $this->info('Listening for changes in Fortnox.');
                $this->log('info', 'Listening for changes in Fortnox.');
                $this->beat();
            },
            onClosed: function (EventConnection $connection, string $reason): void {
                $isReplaced = $connection !== $this->current && $connection !== $this->next;

                if ($isReplaced) {
                    return;
                }

                $this->logProblem("Disconnected from Fortnox: {$reason}");

                if ($connection === $this->current) {
                    $this->current = null;
                    Cache::forget(self::HEARTBEAT_KEY);
                } else {
                    $this->next = null;
                }

                $this->retry();
            },
        );

        $this->next->open();
    }

    protected function dispatchEvent(object $message): void
    {
        $event = EventFactory::fromMessage($message);
        $type = $message->type ?? '';
        $offset = (string) ($message->offset ?? '');

        $this->line("{$type} {$event->entityId}");
        $this->log('info', 'Fortnox event received.', [
            'topic' => $message->topic,
            'type' => $type,
            'entity_id' => $event->entityId,
            'offset' => $offset,
        ]);

        try {
            event($event);
        } catch (Throwable $e) {
            // Without its offset stored, Fortnox sends the event again after a reconnect.
            if ($offset === '' || $this->countAttempt($message->topic, $offset) < self::MAX_ATTEMPTS) {
                throw $e;
            }

            report($e);
            $this->error("Skipped {$type} {$event->entityId} after ".self::MAX_ATTEMPTS.' attempts.');
            $this->log('error', 'Fortnox event skipped, as its listener keeps failing.', [
                'topic' => $message->topic,
                'type' => $type,
                'entity_id' => $event->entityId,
                'offset' => $offset,
                'error' => $e->getMessage(),
            ]);
        }

        if ($offset !== '') {
            $this->offsets()->storeOffset($message->topic, $offset);
        }
    }

    /**
     * Counted in the cache, as the listener may restart between attempts.
     */
    protected function countAttempt(string $topic, string $offset): int
    {
        $key = "fortnox.event_attempts.{$topic}.{$offset}";
        Cache::add($key, 0, now()->addDay());

        return (int) Cache::increment($key);
    }

    protected function logProblem(string $message): void
    {
        $this->warn($message);

        if ($message !== $this->lastProblem) {
            $this->log('warning', $message);
        }

        $this->lastProblem = $message;
    }

    /**
     * A log channel that fails, such as a remote one that is down, must not
     * stop the listener.
     *
     * @param  array<string, string>  $context
     */
    protected function log(string $level, string $message, array $context = []): void
    {
        try {
            Log::channel(config('fortnox.log_channel'))->log($level, $message, $context);
        } catch (Throwable $e) {
            $this->warn('Could not write to the log: '.strtok($e->getMessage(), "\n"));
        }
    }

    protected function retry(): void
    {
        Loop::addTimer(self::RETRY_SECONDS, fn () => $this->connect());
    }

    protected function beat(): void
    {
        if ($this->current?->isSubscribed()) {
            Cache::put(self::HEARTBEAT_KEY, true, self::PING_SECONDS * 3);
        }
    }

    protected function offsets(): EventOffsetStorage
    {
        return app(config('fortnox.events.offset_storage'));
    }

    /**
     * The scheduler renews the token before it expires. It is only renewed
     * here when that did not happen, as renewing twice at once breaks it.
     */
    protected function accessToken(): ?string
    {
        /**
         * @var TokenStorage $storage
         */
        $storage = app(config('fortnox.storage_provider'));

        if ($storage->getToken()?->expiresAt->isPast()) {
            $this->callSilently(RefreshFortnoxAccessToken::class);
        }

        return $storage->getToken()?->token;
    }
}
