<?php

namespace BernskioldMedia\Fortnox\Events;

/**
 * An account in the chart of accounts was deleted in Fortnox.
 */
class AccountDeleted extends FortnoxEvent
{
    public readonly ?int $year;

    public readonly ?string $id;

    public function __construct(object $payload)
    {
        parent::__construct($payload);

        $this->year = isset($payload->year) ? (int) $payload->year : null;
        $this->id = isset($payload->id) ? (string) $payload->id : null;
    }
}
