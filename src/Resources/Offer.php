<?php

namespace BernskioldMedia\Fortnox\Resources;

use BernskioldMedia\Fortnox\Contracts\Resources\Crud\Createable;
use BernskioldMedia\Fortnox\Contracts\Resources\Crud\Readable;
use BernskioldMedia\Fortnox\Contracts\Resources\Crud\Updateable;
use BernskioldMedia\Fortnox\Contracts\Resources\Filters\FiltersDates;
use BernskioldMedia\Fortnox\Contracts\Resources\Filters\FiltersFilter;
use BernskioldMedia\Fortnox\Contracts\Resources\HasVersion2;
use BernskioldMedia\Fortnox\Contracts\Resources\SendsDocument;

class Offer extends BaseResource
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

    public function completed(): static
    {
        return $this->filter('completed');
    }

    public function notCompleted(): static
    {
        return $this->filter('notcompleted');
    }

    public function createOrder(int|string $id): object
    {
        return $this->record($this->client->put($this->path($id, 'createorder')));
    }

    protected function getEndpoint(): string
    {
        return $this->versioned('offers');
    }
}
