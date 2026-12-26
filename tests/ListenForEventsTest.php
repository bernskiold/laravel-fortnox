<?php

use BernskioldMedia\Fortnox\Commands\ListenForEvents;
use BernskioldMedia\Fortnox\Contracts\EventOffsetStorage;
use BernskioldMedia\Fortnox\Data\StoredToken;
use BernskioldMedia\Fortnox\Enums\EventTopic;
use BernskioldMedia\Fortnox\Events\Account\AccountUpdated;
use BernskioldMedia\Fortnox\Events\Customer\CustomerUpdated;
use BernskioldMedia\Fortnox\Events\InvoicePayment\InvoicePaymentBookkept;
use BernskioldMedia\Fortnox\Events\InvoicePayment\InvoicePaymentDeleted;
use BernskioldMedia\Fortnox\Events\UnknownEvent;
use BernskioldMedia\Fortnox\Events\Voucher\VoucherCreated;
use BernskioldMedia\Fortnox\OffsetStorage\CacheOffsetStorage;
use BernskioldMedia\Fortnox\WebSocket\EventFactory;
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
 * @param  string  $name  The record and the type, such as "Customer/customer-updated-v2".
 * @param  array<string, mixed>  $changes
 * @return array<string, mixed>
 */
function eventStub(string $name, array $changes = []): array
{
    return [...json_decode(file_get_contents(__DIR__."/stubs/events/{$name}.json"), true), ...$changes];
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

it('dispatches the matching event for every type Fortnox documents', function () {
    $stubs = array_map(fn (string $file) => eventStub(basename(dirname($file)).'/'.basename($file, '.json')), glob(__DIR__.'/stubs/events/*/*.json'));
    $events = [];
    Event::listen('BernskioldMedia\Fortnox\Events\*', function (string $name, array $data) use (&$events) {
        $events[] = $data[0];
    });
    // Where our name is more than Fortnox's type in another case.
    $renamed = [
        'activity-created' => 'BureauActivityCreated',
        'activity-updated' => 'BureauActivityUpdated',
        'assignment-created' => 'BureauAssignmentCreated',
        'assignment-updated' => 'BureauAssignmentUpdated',
        'assignment-deleted' => 'BureauAssignmentDeleted',
        'invoice-bookkeep' => 'InvoiceBookkept',
        'invoicepayment-bookkeep' => 'InvoicePaymentBookkept',
        'supplier-invoice-bookkeep' => 'SupplierInvoiceBookkept',
        'offer-canceled' => 'OfferCancelled',
        'send-push-notification-queued' => 'PushNotificationQueued',
        'termsofpayments-created' => 'TermOfPaymentCreated',
        'termsofpayments-updated' => 'TermOfPaymentUpdated',
        'termsofpayments-deleted' => 'TermOfPaymentDeleted',
        'waysofdeliveries-created' => 'WayOfDeliveryCreated',
        'waysofdeliveries-updated' => 'WayOfDeliveryUpdated',
        'waysofdeliveries-deleted' => 'WayOfDeliveryDeleted',
    ];

    listenTo($stubs);

    expect($events)->toHaveCount(count($stubs))->toHaveCount(count(EventFactory::EVENTS));

    foreach ($events as $index => $event) {
        $stub = $stubs[$index];
        $type = preg_replace('/-v\d+$/', '', $stub['type']);

        expect(strtolower(class_basename($event)))->toBe(strtolower($renamed[$type] ?? str_replace('-', '', $type)))
            ->and($event::class)->toMatch('/\\\\Events\\\\(\w+)\\\\\1[A-Z][a-z]+$/')
            ->and($event->entityId)->toBe($stub['entityId'])
            ->and($event->tenantId)->toBe('29302')
            ->and((array) $event->payload)->toBe($stub);
    }

    expect(array_values(array_unique(array_column($stubs, 'topic'))))->toEqualCanonicalizing(array_column(EventTopic::cases(), 'value'));
});

it('gives the extra fields some events have', function () {
    $event = fn (string $name, array $changes = []) => EventFactory::fromMessage((object) eventStub($name, $changes));

    expect($event('InvoicePayment/invoicepayment-bookkeep-v1', ['fullyPaid' => false]))->toBeInstanceOf(InvoicePaymentBookkept::class)->invoiceId->toBe('1204')->fullyPaid->toBeFalse()
        ->and($event('InvoicePayment/invoicepayment-deleted-v1'))->toBeInstanceOf(InvoicePaymentDeleted::class)->invoiceId->toBe('1204')
        ->and($event('Account/account-updated-v1'))->toBeInstanceOf(AccountUpdated::class)->year->toBe(2026)->id->toBe('1930')
        ->and($event('Voucher/voucher-created-v1'))->toBeInstanceOf(VoucherCreated::class)->year->toBe(2026)->series->toBe('A')->id->toBe('17')
        ->and(EventFactory::fromMessage((object) ['type' => 'invoicepayment-bookkeep-v1', 'entityId' => '9']))->invoiceId->toBeNull()->fullyPaid->toBeNull();
});

it('remembers the last event per topic', function () {
    listenTo([
        eventStub('Customer/customer-created-v1', ['offset' => 'c1']),
        eventStub('Customer/customer-deleted-v1', ['offset' => 'c2']),
        eventStub('Project/project-updated-v1', ['offset' => 'p1']),
    ]);

    expect($this->offsets->getOffsets())->toBe(['customers' => 'c2', 'projects' => 'p1']);
});

it('passes on a type it does not know', function () {
    Event::fake([UnknownEvent::class]);

    listenTo([eventStub('Customer/customer-updated-v2', ['type' => 'customer-merged-v1', 'offset' => 'c9'])]);

    Event::assertDispatched(UnknownEvent::class, fn (UnknownEvent $event) => $event->payload->type === 'customer-merged-v1');
    expect($this->offsets->getOffsets())->toBe(['customers' => 'c9']);
});

it('leaves an event whose listener failed to be replayed', function () {
    Exceptions::fake();
    Event::listen(fn (CustomerUpdated $event) => $event->entityId === '2' ? throw new RuntimeException('Queue is down') : null);

    listenTo([
        eventStub('Customer/customer-updated-v2', ['entityId' => '1', 'offset' => 'c1']),
        eventStub('Customer/customer-updated-v2', ['entityId' => '2', 'offset' => 'c2']),
        eventStub('Customer/customer-updated-v2', ['entityId' => '3', 'offset' => 'c3']),
    ]);

    Exceptions::assertReported(fn (RuntimeException $e) => $e->getMessage() === 'Queue is down');
    expect($this->offsets->getOffsets())->toBe(['customers' => 'c1'])
        ->and(ListenForEvents::isListening())->toBeFalse();
});

it('skips an event after five failed attempts and continues with the next', function () {
    Exceptions::fake();
    $file = tempnam(sys_get_temp_dir(), 'fortnox-log');
    config()->set(['logging.channels.fortnox' => ['driver' => 'single', 'path' => $file], 'fortnox.log_channel' => 'fortnox']);
    $handled = [];
    Event::listen(function (CustomerUpdated $event) use (&$handled) {
        $handled[] = $event->entityId;

        if ($event->entityId === '2') {
            throw new RuntimeException('Cannot be handled');
        }
    });
    $messages = [
        eventStub('Customer/customer-updated-v2', ['entityId' => '2', 'offset' => 'c2']),
        eventStub('Customer/customer-updated-v2', ['entityId' => '3', 'offset' => 'c3']),
    ];

    // Each run is a new listener that Fortnox sends the same events to.
    foreach (range(1, 4) as $attempt) {
        listenTo($messages);
    }

    expect($handled)->toBe(['2', '2', '2', '2'])
        ->and($this->offsets->getOffsets())->toBe([]);

    listenTo($messages);

    $log = file_get_contents($file);
    Log::forgetChannel('fortnox');
    @unlink($file);

    expect($handled)->toBe(['2', '2', '2', '2', '2', '3'])
        ->and($this->offsets->getOffsets())->toBe(['customers' => 'c3'])
        ->and(ListenForEvents::isListening())->toBeTrue()
        ->and($log)->toContain('ERROR: Fortnox event skipped, as its listener keeps failing. {"topic":"customers","type":"customer-updated-v2","entity_id":"2","offset":"c2","error":"Cannot be handled"}');
    Exceptions::assertReportedCount(5);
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

    listenTo([eventStub('Customer/customer-updated-v2', ['entityId' => '12', 'offset' => 'c1'])]);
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

    listenTo([eventStub('Customer/customer-updated-v2', ['offset' => 'c1']), eventStub('Customer/customer-updated-v2', ['offset' => 'c2'])]);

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

    $commands = listenTo([eventStub('Customer/customer-updated-v2', ['entityId' => '1', 'offset' => 'c6'])]);

    expect($commands[1]['topics'][0])->toBe(['topic' => 'customers', 'offset' => 'c5'])
        ->and($storage->offsets)->toBe(['customers' => 'c6']);
});

it('explains that topics are missing', function () {
    config()->set('fortnox.events.topics', []);

    $this->artisan(ListenForEvents::class)->expectsOutputToContain('fortnox.events.topics')->assertFailed();
});
