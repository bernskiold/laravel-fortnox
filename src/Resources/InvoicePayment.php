<?php

namespace BernskioldMedia\Fortnox\Resources;

use BernskioldMedia\Fortnox\Contracts\Resources\Crud\Createable;
use BernskioldMedia\Fortnox\Contracts\Resources\Crud\Deleteable;
use BernskioldMedia\Fortnox\Contracts\Resources\Crud\Readable;
use BernskioldMedia\Fortnox\Contracts\Resources\Crud\Updateable;

class InvoicePayment extends BaseResource
{
    use Readable;
    use Createable;
    use Updateable;
    use Deleteable;

    public function bookkeep(int|string $id): object
    {
        return $this->record($this->client->put($this->path($id, 'bookkeep')));
    }

    protected function getEndpoint(): string
    {
        return 'invoicepayments';
    }
}
