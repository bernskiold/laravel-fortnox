<?php

namespace BernskioldMedia\Fortnox\Resources;

use BernskioldMedia\Fortnox\Contracts\Resources\Crud\Createable;
use BernskioldMedia\Fortnox\Contracts\Resources\Crud\Deleteable;
use BernskioldMedia\Fortnox\Contracts\Resources\Crud\Readable;

class SupplierInvoiceFileConnection extends BaseResource
{
    use Readable;
    use Createable;
    use Deleteable;

    public function supplierInvoice(int|string $number): static
    {
        return $this->search('supplierinvoicenumber', $number);
    }

    protected function getEndpoint(): string
    {
        return 'supplierinvoicefileconnections';
    }
}
