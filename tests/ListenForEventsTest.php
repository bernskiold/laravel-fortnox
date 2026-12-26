<?php

use BernskioldMedia\Fortnox\Commands\ListenForEvents;
use BernskioldMedia\Fortnox\Contracts\EventOffsetStorage;
use BernskioldMedia\Fortnox\Data\StoredToken;
use BernskioldMedia\Fortnox\Enums\EventTopic;
use BernskioldMedia\Fortnox\Enums\EventType;
use BernskioldMedia\Fortnox\Events\FortnoxEventReceived;
use BernskioldMedia\Fortnox\OffsetStorage\CacheOffsetStorage;
use GuzzleHttp\Psr7\HttpFactory;
use GuzzleHttp\Psr7\Message;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Event;
use Illuminate\Support\Facades\Exceptions;
use Illuminate\Support\Facades\Log;
use Monolog\Handler\AbstractProcessingHandler;
use Monolog\Logger;
use Monolog\LogRecord;
use Ratchet\RFC6455\Handshake\RequestVerifier;
use Ratchet\RFC6455\Handshake\ServerNegotiator;
use Ratchet\RFC6455\Messaging\CloseFrameChecker;
use Ratchet\RFC6455\Messaging\MessageBuffer;
use React\EventLoop\Loop;
use React\Socket\ConnectionInterface;
use React\Socket\SocketServer;

/**
 * Runs the command against a local WebSocket server that answers every command
 * and sends the given messages once subscribed.
 *
 * @param  list<array<string, mixed>>  $messages
 * @return list<array<string, mixed>> The commands the server received.
 */
function listenTo(array $messages, string $result = 'ok'): array
{
    $commands = [];
    $timer = Loop::addTimer(10, fn () => Loop::stop());
    $stopSoon = function () use (&$timer) {
        Loop::cancelTimer($timer);
        $timer = Loop::addTimer(0.3, fn () => Loop::stop());
    };
    $server = new SocketServer('127.0.0.1:0');
    config()->set('fortnox.events.url', str_replace('tcp://', 'ws://', $server->getAddress()).'/topics-v1');

    $server->on('connection', function (ConnectionInterface $socket) use (&$commands, $messages, $result, $stopSoon) {
        $buffer = null;
        $socket->on('close', $stopSoon);

        $socket->on('data', function (string $data) use ($socket, &$buffer, &$commands, $messages, $result, $stopSoon) {
            if ($buffer) {
                $buffer->onData($data);

                return;
            }

            $socket->write(Message::toString((new ServerNegotiator(new RequestVerifier(), new HttpFactory()))->handshake(Message::parseRequest($data))));
            $buffer = new MessageBuffer(new CloseFrameChecker(), function ($message) use (&$buffer, &$commands, $messages, $result, $stopSoon) {
                $commands[] = $command = json_decode($message->getPayload(), true);
                $buffer->sendMessage(json_encode(['response' => $command['command'], 'result' => $result]));

                if ($command['command'] === 'subscribe-v1') {
                    array_map(fn (array $event) => $buffer->sendMessage(json_encode($event)), $messages);
                    $stopSoon();
                }
            }, sender: fn (string $data) => $socket->write($data));
        });
    });

    test()->artisan(ListenForEvents::class)->assertSuccessful()->run();
    Loop::cancelTimer($timer);
    $server->close();

    return $commands;
}

/**
 * A message as Fortnox sends it, from tests/stubs/events.
 *
 * @param  array<string, mixed>  $changes
 * @return array<string, mixed>
 */
function eventStub(string $type, array $changes = []): array
{
    return [...json_decode(file_get_contents(__DIR__."/stubs/events/{$type}.json"), true), ...$changes];
}

beforeEach(function () {
    config()->set([
        'fortnox.client_secret' => 'app-secret',
        'fortnox.events.topics' => [EventTopic::Customers, 'projects'],
    ]);
    Cache::put('fortnox.token', (new StoredToken('the-token', 'refresh', now()->addHour()))->toArray());
    $this->offsets = new CacheOffsetStorage();
});

it('signs in and continues each topic from where it was', function () {
    $this->offsets->storeOffset('projects', 'p7');

    expect(listenTo([]))->toBe([
        ['command' => 'add-tenants-v1', 'includeChildTenants' => false, 'clientSecret' => 'app-secret', 'accessTokens' => ['Bearer the-token']],
        ['command' => 'add-topics-v1', 'topics' => [['topic' => 'customers'], ['topic' => 'projects', 'offset' => 'p7']]],
        ['command' => 'subscribe-v1'],
    ])->and(ListenForEvents::isListening())->toBeTrue();
});

it('dispatches an event for every type Fortnox documents', function () {
    $stubs = array_map(fn (string $file) => eventStub(basename($file, '.json')), glob(__DIR__.'/stubs/events/*.json'));
    $events = [];
    Event::listen(function (FortnoxEventReceived $event) use (&$events) {
        $events[] = $event;
    });

    listenTo($stubs);

    expect($events)->toHaveCount(count($stubs));

    foreach ($events as $index => $event) {
        $stub = $stubs[$index];

        expect("{$event->type?->value}-v{$event->version}")->toBe($stub['type'])
            ->and($event->topic?->value)->toBe($stub['topic'])
            ->and($event->entityId)->toBe($stub['entityId'])
            ->and($event->tenantId)->toBe('29302')
            ->and((array) $event->payload)->toBe($stub);
    }

    // Nothing in the enums is without a stub.
    expect(array_unique(array_map(fn ($event) => $event->type, $events), SORT_REGULAR))->toHaveCount(count(EventType::cases()))
        ->and(array_unique(array_map(fn ($event) => $event->topic, $events), SORT_REGULAR))->toHaveCount(count(EventTopic::cases()));
});

it('gives the extra fields of a payment', function () {
    $event = FortnoxEventReceived::fromMessage((object) eventStub('invoicepayment-bookkeep-v1'));

    expect($event)->topic->toBe(EventTopic::Invoices)->type->toBe(EventType::InvoicePaymentBookkeep)
        ->and($event->payload)->invoiceId->toBe('1204')->fullyPaid->toBeTrue();
});

it('remembers the last event per topic', function () {
    listenTo([
        eventStub('customer-created-v1', ['offset' => 'c1']),
        eventStub('customer-deleted-v1', ['offset' => 'c2']),
        eventStub('project-updated-v1', ['offset' => 'p1']),
    ]);

    expect($this->offsets->getOffsets())->toBe(['customers' => 'c2', 'projects' => 'p1']);
});

it('passes on a type it does not know', function () {
    Event::fake([FortnoxEventReceived::class]);

    listenTo([eventStub('customer-updated-v2', ['type' => 'customer-merged-v3', 'offset' => 'c9'])]);

    Event::assertDispatched(FortnoxEventReceived::class, fn (FortnoxEventReceived $event) => $event->type === null
        && $event->topic === EventTopic::Customers && $event->version === 3 && $event->payload->type === 'customer-merged-v3');
    expect($this->offsets->getOffsets())->toBe(['customers' => 'c9']);
});

it('leaves an event whose listener failed to be replayed', function () {
    Exceptions::fake();
    Event::listen(fn (FortnoxEventReceived $event) => $event->entityId === '2' ? throw new RuntimeException('Queue is down') : null);

    listenTo([
        eventStub('customer-updated-v2', ['entityId' => '1', 'offset' => 'c1']),
        eventStub('customer-updated-v2', ['entityId' => '2', 'offset' => 'c2']),
        eventStub('customer-updated-v2', ['entityId' => '3', 'offset' => 'c3']),
    ]);

    Exceptions::assertReported(fn (RuntimeException $e) => $e->getMessage() === 'Queue is down');
    expect($this->offsets->getOffsets())->toBe(['customers' => 'c1'])
        ->and(ListenForEvents::isListening())->toBeFalse();
});

it('is not listening when Fortnox rejects the sign-in', function () {
    Exceptions::fake();

    expect(listenTo([], result: 'error'))->toHaveCount(1)
        ->and(ListenForEvents::isListening())->toBeFalse();
    Exceptions::assertReported(fn (RuntimeException $e) => $e->getMessage() === 'Fortnox rejected add-tenants-v1');
});

it('logs to the configured channel without secrets', function () {
    $file = tempnam(sys_get_temp_dir(), 'fortnox-log');
    config()->set(['logging.channels.fortnox' => ['driver' => 'single', 'path' => $file], 'fortnox.log_channel' => 'fortnox']);
    Exceptions::fake();

    listenTo([eventStub('customer-updated-v2', ['entityId' => '12', 'offset' => 'c1'])]);
    listenTo([], result: 'error');

    $log = file_get_contents($file);
    Log::forgetChannel('fortnox');
    @unlink($file);

    expect($log)
        ->toContain('INFO: Listening for changes in Fortnox.')
        ->toContain('INFO: Fortnox event received. {"topic":"customers","type":"customer-updated-v2","entity_id":"12","offset":"c1"}')
        ->toContain('WARNING: Disconnected from Fortnox: Fortnox rejected add-tenants-v1')
        ->not->toContain('the-token')
        ->not->toContain('app-secret');
});

it('keeps listening when the log channel fails', function () {
    config()->set(['logging.channels.broken' => ['driver' => 'custom', 'via' => fn () => new Logger('broken', [new class () extends AbstractProcessingHandler {
        protected function write(LogRecord $record): void
        {
            throw new RuntimeException('Log server is down');
        }
    }])], 'fortnox.log_channel' => 'broken']);

    listenTo([eventStub('customer-updated-v2', ['offset' => 'c1']), eventStub('customer-updated-v2', ['offset' => 'c2'])]);

    expect($this->offsets->getOffsets())->toBe(['customers' => 'c2'])
        ->and(ListenForEvents::isListening())->toBeTrue();
});

it('uses the configured offset storage', function () {
    $storage = new class () implements EventOffsetStorage {
        public array $offsets = ['customers' => 'c5'];

        public function getOffsets(): array
        {
            return $this->offsets;
        }

        public function storeOffset(string $topic, string $offset): void
        {
            $this->offsets[$topic] = $offset;
        }

        public function deleteOffsets(): void
        {
            $this->offsets = [];
        }
    };
    $this->app->instance('test-offsets', $storage);
    config()->set('fortnox.events.offset_storage', 'test-offsets');

    $commands = listenTo([eventStub('customer-updated-v2', ['entityId' => '1', 'offset' => 'c6'])]);

    expect($commands[1]['topics'][0])->toBe(['topic' => 'customers', 'offset' => 'c5'])
        ->and($storage->offsets)->toBe(['customers' => 'c6']);
});

it('explains that topics are missing', function () {
    config()->set('fortnox.events.topics', []);

    $this->artisan(ListenForEvents::class)->expectsOutputToContain('fortnox.events.topics')->assertFailed();
});
