<?php

namespace BernskioldMedia\Fortnox\Resources;

use BernskioldMedia\Fortnox\Contracts\Resources\Crud\Createable;
use BernskioldMedia\Fortnox\Contracts\Resources\Crud\Deleteable;
use BernskioldMedia\Fortnox\Contracts\Resources\Crud\Retrievable;
use BernskioldMedia\Fortnox\Contracts\Resources\Crud\Updateable;

class SupplierInvoiceExternalUrlConnection extends BaseResource
{
    use Retrievable;
    use Createable;
    use Updateable;
    use Deleteable;

    protected function getEndpoint(): string
    {
        return 'supplierinvoiceexternalurlconnections';
    }

    protected function getSingularKey(): string
    {
        return 'SupplierInvoiceExternalURLConnection';
    }
}
