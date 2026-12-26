<?php

namespace BernskioldMedia\Fortnox\Resources;

use BernskioldMedia\Fortnox\Contracts\Resources\Crud\Collectable;
use BernskioldMedia\Fortnox\Contracts\Resources\Crud\Createable;
use BernskioldMedia\Fortnox\Contracts\Resources\Crud\Deleteable;
use BernskioldMedia\Fortnox\Contracts\Resources\Crud\Retrievable;
use BernskioldMedia\Fortnox\Contracts\Resources\Crud\Updateable;
use Illuminate\Support\Collection;

class StockPoint extends ApiResource
{
    use Collectable;
    use Retrievable;
    use Createable;
    use Updateable;
    use Deleteable;

    public function getMany(int|string ...$ids): Collection
    {
        return Collection::wrap($this->client->get($this->path('multi'), [...$this->query, 'ids' => $ids]));
    }

    public function locations(int|string $id): Collection
    {
        return Collection::wrap($this->client->get($this->path($id, 'stocklocations'), $this->query));
    }

    /**
     * @param  list<array{code: string, name?: string}>  $locations
     */
    public function addLocations(int|string $id, array $locations): Collection
    {
        return Collection::wrap($this->client->post($this->path($id), $locations));
    }

    protected function getEndpoint(): string
    {
        return '/api/warehouse/stockpoints-v1';
    }
}
