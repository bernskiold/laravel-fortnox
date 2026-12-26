<?php

namespace BernskioldMedia\Fortnox\Events;

/**
 * A payment of an invoice was bookkept in Fortnox.
 */
class InvoicePaymentBookkept extends FortnoxEvent
{
    public readonly ?string $invoiceId;

    public readonly ?bool $fullyPaid;

    public function __construct(object $payload)
    {
        parent::__construct($payload);

        $this->invoiceId = isset($payload->invoiceId) ? (string) $payload->invoiceId : null;
        $this->fullyPaid = isset($payload->fullyPaid) ? (bool) $payload->fullyPaid : null;
    }
}
