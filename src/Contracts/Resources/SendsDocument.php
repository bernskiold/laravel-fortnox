<?php

namespace BernskioldMedia\Fortnox\Contracts\Resources;

/**
 * What offers and orders have in common.
 */
trait SendsDocument
{
    public function cancel(int|string $id): object
    {
        return $this->record($this->client->put($this->path($id, 'cancel')));
    }

    public function createInvoice(int|string $id): object
    {
        return $this->record($this->client->put($this->path($id, 'createinvoice')));
    }

    public function markAsSent(int|string $id): object
    {
        return $this->record($this->client->put($this->path($id, 'externalprint')));
    }

    /**
     * Sends the document to the customer.
     */
    public function sendViaEmail(int|string $id): object
    {
        return $this->record($this->client->get($this->path($id, 'email')));
    }

    /**
     * The PDF. Fortnox marks the document as sent.
     */
    public function print(int|string $id): string
    {
        return $this->client->contents($this->path($id, 'print'));
    }

    /**
     * The PDF, without marking the document as sent.
     */
    public function preview(int|string $id): string
    {
        return $this->client->contents($this->path($id, 'preview'));
    }
}
