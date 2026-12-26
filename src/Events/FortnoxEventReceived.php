<?php

namespace BernskioldMedia\Fortnox\Events;

use BernskioldMedia\Fortnox\Enums\EventTopic;
use BernskioldMedia\Fortnox\Enums\EventType;

/**
 * Something changed in Fortnox. The event says which record it was, but not
 * what changed, so fetch the record from the API for its current values.
 */
class FortnoxEventReceived
{
    /**
     * @param  EventTopic|null  $topic  Null for a topic this package does not know yet.
     * @param  EventType|null  $type  Null for a type this package does not know yet.
     * @param  int  $version  Fortnox raises it when the payload of a type changes.
     * @param  string  $entityId  The affected record, such as the customer number.
     * @param  object  $payload  The whole message, for the raw values and the fields only some types have.
     */
    public function __construct(
        public readonly ?EventTopic $topic,
        public readonly ?EventType $type,
        public readonly int $version,
        public readonly string $entityId,
        public readonly string $tenantId,
        public readonly object $payload,
    ) {
    }

    /**
     * @param  object  $message  The decoded JSON from Fortnox.
     */
    public static function fromMessage(object $message): self
    {
        preg_match('/^(.+?)(?:-v(\d+))?$/', $message->type ?? '', $type);

        return new self(
            topic: EventTopic::tryFrom($message->topic),
            type: EventType::tryFrom($type[1] ?? ''),
            version: (int) ($type[2] ?? 1),
            entityId: (string) ($message->entityId ?? ''),
            tenantId: (string) ($message->tenantId ?? ''),
            payload: $message,
        );
    }
}
