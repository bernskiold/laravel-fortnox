<?php

namespace BernskioldMedia\Fortnox\Events;

/**
 * A payment of an invoice was deleted in Fortnox.
 */
class InvoicePaymentDeleted extends FortnoxEvent
{
    public readonly ?string $invoiceId;

    public function __construct(object $payload)
    {
        parent::__construct($payload);

        $this->invoiceId = isset($payload->invoiceId) ? (string) $payload->invoiceId : null;
    }
}
