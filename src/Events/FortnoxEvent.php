<?php

namespace BernskioldMedia\Fortnox\Events;

/**
 * Something changed in Fortnox. The event says which record it was, but not
 * what changed, so fetch the record from the API for its current values.
 */
abstract class FortnoxEvent
{
    /** The affected record, such as the customer number. */
    public readonly string $entityId;

    /** The Fortnox company it happened in. */
    public readonly string $tenantId;

    /**
     * @param  object  $payload  The whole message as Fortnox sent it.
     */
    public function __construct(
        public readonly object $payload,
    ) {
        $this->entityId = (string) ($payload->entityId ?? '');
        $this->tenantId = (string) ($payload->tenantId ?? '');
    }
}
