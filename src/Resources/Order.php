<?php

namespace BernskioldMedia\Fortnox\Resources;

use BernskioldMedia\Fortnox\Contracts\Resources\Crud\Createable;
use BernskioldMedia\Fortnox\Contracts\Resources\Crud\Readable;
use BernskioldMedia\Fortnox\Contracts\Resources\Crud\Updateable;
use BernskioldMedia\Fortnox\Contracts\Resources\Filters\FiltersDates;
use BernskioldMedia\Fortnox\Contracts\Resources\Filters\FiltersFilter;
use BernskioldMedia\Fortnox\Contracts\Resources\HasVersion2;
use BernskioldMedia\Fortnox\Contracts\Resources\SendsDocument;

class Order extends BaseResource
{
    use Readable;
    use Createable;
    use Updateable;
    use FiltersDates;
    use FiltersFilter;
    use HasVersion2;
    use SendsDocument;

    public function cancelled(): static
    {
        return $this->filter('cancelled');
    }

    public function expired(): static
    {
        return $this->filter('expired');
    }

    public function invoiced(): static
    {
        return $this->filter('invoicecreated');
    }

    public function notInvoiced(): static
    {
        return $this->filter('invoicenotcreated');
    }

    protected function getEndpoint(): string
    {
        return $this->versioned('orders');
    }
}
