<?php

namespace BernskioldMedia\Fortnox\Resources;

use BernskioldMedia\Fortnox\Contracts\Resources\Crud\Retrievable;
use Illuminate\Support\Collection;

/**
 * Requests to create invoices from recurrings.
 */
class RecurringInvoiceRequest extends ApiResource
{
    use Retrievable;

    /**
     * @param  list<string>  $recurringIds  At most 100.
     * @param  list<string>  $statuses
     */
    public function for(array $recurringIds, array $statuses = []): Collection
    {
        return Collection::wrap($this->client->get($this->getEndpoint(), ['recurring-ids' => implode(',', $recurringIds), 'status' => implode(',', $statuses) ?: null]));
    }

    /**
     * Creates the invoices at once, for at most 100 recurrings, or in the background.
     *
     * @param  list<string>  $recurringIds
     */
    public function create(array $recurringIds, bool $async = false): object
    {
        return $this->client->post($this->getEndpoint(), ['recurring_ids' => $recurringIds], ['processing-mode' => $async ? 'ASYNC' : 'SYNC']);
    }

    protected function getEndpoint(): string
    {
        return '/api/recurring-billing/recurrings-invoice-requests-v1';
    }
}
