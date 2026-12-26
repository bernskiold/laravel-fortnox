<?php

namespace BernskioldMedia\Fortnox\Resources;

use BernskioldMedia\Fortnox\Contracts\Resources\Crud\Createable;
use BernskioldMedia\Fortnox\Contracts\Resources\Crud\Retrievable;
use Carbon\Carbon;

/**
 * Invoices sent with Fortnox Finans. Creating one sends the invoice.
 */
class NoxFinansInvoice extends BaseResource
{
    use Retrievable;
    use Createable;

    /**
     * Stops the reminders, for up to 60 days.
     */
    public function pause(int|string $invoiceNumber, Carbon $until): object
    {
        return $this->record($this->client->put($this->path($invoiceNumber, 'pause'), ['NoxFinansInvoice' => ['PausedUntilDate' => $until->format('Y-m-d')]]));
    }

    public function unpause(int|string $invoiceNumber): object
    {
        return $this->record($this->client->put($this->path($invoiceNumber, 'unpause')));
    }

    public function stop(int|string $invoiceNumber): object
    {
        return $this->record($this->client->put($this->path($invoiceNumber, 'stop')));
    }

    public function reportPayment(int|string $invoiceNumber, array $data): object
    {
        return $this->record($this->client->put($this->path($invoiceNumber, 'report-payment'), $data));
    }

    public function takeFees(int|string $invoiceNumber): object
    {
        return $this->record($this->client->put($this->path($invoiceNumber, 'take-fees')));
    }

    protected function getEndpoint(): string
    {
        return 'noxfinansinvoices';
    }
}
