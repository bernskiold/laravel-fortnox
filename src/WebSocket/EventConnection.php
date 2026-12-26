<?php

namespace BernskioldMedia\Fortnox\WebSocket;

use Closure;
use GuzzleHttp\Psr7\HttpFactory;
use GuzzleHttp\Psr7\Message;
use GuzzleHttp\Psr7\Uri;
use Ratchet\RFC6455\Handshake\ClientNegotiator;
use Ratchet\RFC6455\Messaging\CloseFrameChecker;
use Ratchet\RFC6455\Messaging\Frame;
use Ratchet\RFC6455\Messaging\FrameInterface;
use Ratchet\RFC6455\Messaging\MessageBuffer;
use React\Socket\ConnectionInterface;
use React\Socket\Connector;
use RuntimeException;
use Throwable;

/**
 * One WebSocket connection to Fortnox's change events. It signs in, subscribes
 * to the topics and passes on each event, and reports once when it ends.
 *
 * @see https://www.fortnox.se/developer/guides-and-good-to-know/websockets
 */
class EventConnection
{
    protected ?ConnectionInterface $socket = null;

    protected ?MessageBuffer $messages = null;

    protected bool $closed = false;

    protected bool $subscribed = false;

    protected int $lastHeardAt;

    /**
     * @param  array<string, string|null>  $topics  The offset to continue from, by topic.
     * @param  Closure(object): void  $onEvent
     * @param  Closure(self): void  $onSubscribed
     * @param  Closure(self, string): void  $onClosed
     */
    public function __construct(
        protected string $url,
        protected string $clientSecret,
        protected string $accessToken,
        protected array $topics,
        protected Closure $onEvent,
        protected Closure $onSubscribed,
        protected Closure $onClosed,
    ) {
        $this->lastHeardAt = time();
    }

    public function open(): void
    {
        $uri = new Uri($this->url);
        $isSecure = $uri->getScheme() === 'wss';
        $address = ($isSecure ? 'tls://' : 'tcp://').$uri->getHost().':'.($uri->getPort() ?? ($isSecure ? 443 : 80));

        (new Connector(['timeout' => 15]))->connect($address)->then(
            fn (ConnectionInterface $socket) => $this->shakeHands($socket, $uri),
            fn (Throwable $e) => $this->close($e->getMessage()),
        );
    }

    public function isSubscribed(): bool
    {
        return $this->subscribed && ! $this->closed;
    }

    /**
     * Asks for a sign of life, and gives up on a connection that has gone quiet.
     */
    public function ping(): void
    {
        if (time() - $this->lastHeardAt > 90) {
            $this->close('No answer for 90 seconds');

            return;
        }

        $this->messages?->sendFrame($this->messages->newFrame('', true, Frame::OP_PING));
    }

    public function close(string $reason): void
    {
        if ($this->closed) {
            return;
        }

        $this->closed = true;
        $this->socket?->close();
        ($this->onClosed)($this, $reason);
    }

    protected function shakeHands(ConnectionInterface $socket, Uri $uri): void
    {
        if ($this->closed) {
            $socket->close();

            return;
        }

        $this->socket = $socket;
        $negotiator = new ClientNegotiator(new HttpFactory());
        $request = $negotiator->generateRequest($uri);
        $received = '';

        $socket->on('close', fn () => $this->close('Connection closed'));
        $socket->on('error', fn (Throwable $e) => $this->close($e->getMessage()));
        $socket->on('data', function (string $data) use ($negotiator, $request, &$received): void {
            $this->lastHeardAt = time();

            try {
                if ($this->messages) {
                    $this->messages->onData($data);

                    return;
                }

                $received .= $data;

                if (! str_contains($received, "\r\n\r\n")) {
                    return;
                }

                [$headers, $rest] = explode("\r\n\r\n", $received, 2);
                $response = Message::parseResponse($headers."\r\n\r\n");

                if (! $negotiator->validateResponse($request, $response)) {
                    throw new RuntimeException('Fortnox refused the connection with status '.$response->getStatusCode());
                }

                $this->startMessages();

                if ($rest !== '') {
                    $this->messages->onData($rest);
                }
            } catch (Throwable $e) {
                report($e);
                $this->close($e->getMessage());
            }
        });

        $socket->write(Message::toString($request));
    }

    protected function startMessages(): void
    {
        $this->messages = new MessageBuffer(
            new CloseFrameChecker(),
            fn ($message) => $this->receive(json_decode($message->getPayload(), flags: JSON_THROW_ON_ERROR)),
            fn (FrameInterface $frame) => match ($frame->getOpcode()) {
                Frame::OP_PING => $this->messages->sendFrame($this->messages->newFrame($frame->getPayload(), true, Frame::OP_PONG)),
                Frame::OP_CLOSE => $this->close('Fortnox closed the connection'),
                default => null,
            },
            expectMask: false,
            sender: fn (string $data) => $this->socket->write($data),
        );

        $this->send([
            'command' => 'add-tenants-v1',
            'includeChildTenants' => false,
            'clientSecret' => $this->clientSecret,
            'accessTokens' => ['Bearer '.$this->accessToken],
        ]);
    }

    protected function receive(object $message): void
    {
        if ($this->closed) {
            return;
        }

        if (! isset($message->response)) {
            if (isset($message->topic)) {
                ($this->onEvent)($message);
            }

            return;
        }

        // The answer repeats the access token, so only these parts are reported.
        if (($message->result ?? null) !== 'ok') {
            $topics = implode(', ', $message->invalidTopics ?? []);

            throw new RuntimeException(trim("Fortnox rejected {$message->response} {$topics}"));
        }

        match ($message->response) {
            'add-tenants-v1' => $this->send([
                'command' => 'add-topics-v1',
                'topics' => array_map(
                    fn (string $topic, ?string $offset): array => array_filter(['topic' => $topic, 'offset' => $offset]),
                    array_keys($this->topics),
                    $this->topics,
                ),
            ]),
            'add-topics-v1' => $this->send(['command' => 'subscribe-v1']),
            'subscribe-v1' => $this->markSubscribed(),
            default => null,
        };
    }

    protected function markSubscribed(): void
    {
        $this->subscribed = true;
        ($this->onSubscribed)($this);
    }

    /**
     * @param  array<string, mixed>  $command
     */
    protected function send(array $command): void
    {
        $this->messages->sendMessage(json_encode($command, JSON_THROW_ON_ERROR | JSON_UNESCAPED_SLASHES));
    }
}
