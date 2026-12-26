<?php

namespace BernskioldMedia\Fortnox\Resources;

use BernskioldMedia\Fortnox\Contracts\Resources\Crud\Createable;
use BernskioldMedia\Fortnox\Contracts\Resources\Crud\Deleteable;
use BernskioldMedia\Fortnox\Contracts\Resources\Crud\Readable;
use BernskioldMedia\Fortnox\Contracts\Resources\Crud\Updateable;
use BernskioldMedia\Fortnox\Contracts\Resources\Filters\FiltersFilter;
use Carbon\Carbon;

class Contract extends BaseResource
{
    use Readable;
    use Createable;
    use Updateable;
    use Deleteable;

    use FiltersFilter;

    public function active(): static
    {
        return $this->filter('active');
    }

    public function inactive(): static
    {
        return $this->filter('inactive');
    }

    public function finished(): static
    {
        return $this->filter('finished');
    }

    public function createInvoice(int $contractId, ?Carbon $invoiceDate = null): object
    {
        return $this->record($this->client->put($this->path($contractId, 'createinvoice'), query: ['invoicedate' => $invoiceDate?->format('Y-m-d')]));
    }

    public function finish(int $contractId): object
    {
        return $this->record($this->client->put($this->path($contractId, 'finish')));
    }

    public function increaseInvoiceCount(int $contractId): object
    {
        return $this->client->put($this->getEndpoint()."/$contractId/increaseinvoicecount")->{$this->getSingularKey()};
    }

    protected function getEndpoint(): string
    {
        return 'contracts';
    }
}
