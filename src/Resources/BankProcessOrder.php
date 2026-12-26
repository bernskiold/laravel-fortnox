<?php

namespace BernskioldMedia\Fortnox\Resources;

use BernskioldMedia\Fortnox\Contracts\Resources\Crud\Retrievable;
use BernskioldMedia\Fortnox\Contracts\Resources\HasBankDocuments;
use Carbon\Carbon;

/**
 * For banks: orders to change a company.
 */
class BankProcessOrder extends ApiResource
{
    use Retrievable;
    use HasBankDocuments;

    /**
     * An object with the matching orders.
     */
    public function findByOrganizationNumber(string $number): object
    {
        return $this->client->get($this->path('find-by-organization-number', $number));
    }

    /**
     * Creates or replaces a document. Use it instead of createDocument(), which Fortnox has deprecated here.
     */
    public function saveDocument(string $id, string $type, string $contents, string $filename, ?Carbon $inEffect = null): void
    {
        $this->uploadDocument('PUT', $id, $type, $contents, $filename, $inEffect);
    }

    protected function getEndpoint(): string
    {
        return '/api/bank-process-orders/v1';
    }
}
