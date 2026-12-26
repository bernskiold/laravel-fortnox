<?php

namespace BernskioldMedia\Fortnox\Resources;

use BernskioldMedia\Fortnox\Contracts\Resources\Crud\Collectable;
use BernskioldMedia\Fortnox\Contracts\Resources\Crud\Createable;
use BernskioldMedia\Fortnox\Contracts\Resources\Crud\Retrievable;
use BernskioldMedia\Fortnox\Contracts\Resources\Crud\Updateable;
use Carbon\Carbon;

class IncomingGoods extends ApiResource
{
    use Collectable;
    use Retrievable;
    use Createable;
    use Updateable;

    /**
     * Changes only the given fields.
     */
    public function partialUpdate(int|string $id, array $data): object
    {
        return $this->client->patch($this->path($id), $data);
    }

    /**
     * Finishes the bookkeeping on the date. No more supplier invoices can be matched afterwards.
     */
    public function complete(int|string $id, Carbon $date): void
    {
        $this->client->put($this->path($id, 'completed'), $date->format('Y-m-d'));
    }

    public function release(int|string $id): void
    {
        $this->client->put($this->path($id, 'release'));
    }

    public function void(int|string $id): void
    {
        $this->client->put($this->path($id, 'void'));
    }

    protected function getEndpoint(): string
    {
        return '/api/warehouse/incominggoods-v1';
    }
}
