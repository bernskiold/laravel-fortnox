<?php

namespace BernskioldMedia\Fortnox\Events\Voucher;

use BernskioldMedia\Fortnox\Events\FortnoxEvent;

/**
 * A voucher was updated in Fortnox.
 */
class VoucherUpdated extends FortnoxEvent
{
    public readonly ?int $year;

    public readonly ?string $series;

    public readonly ?string $id;

    public function __construct(object $payload)
    {
        parent::__construct($payload);

        $this->year = isset($payload->year) ? (int) $payload->year : null;
        $this->series = isset($payload->series) ? (string) $payload->series : null;
        $this->id = isset($payload->id) ? (string) $payload->id : null;
    }
}
