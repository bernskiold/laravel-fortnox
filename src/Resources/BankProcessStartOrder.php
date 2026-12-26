<?php

namespace BernskioldMedia\Fortnox\Resources;

use BernskioldMedia\Fortnox\Contracts\Resources\Crud\Retrievable;
use BernskioldMedia\Fortnox\Contracts\Resources\HasBankDocuments;

/**
 * For banks: orders to start a company.
 */
class BankProcessStartOrder extends ApiResource
{
    use Retrievable;
    use HasBankDocuments;

    protected function getEndpoint(): string
    {
        return '/api/bank-process-start-orders/v1';
    }
}
