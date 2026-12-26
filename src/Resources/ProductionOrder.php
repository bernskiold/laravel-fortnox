<?php

namespace BernskioldMedia\Fortnox\Resources;

use BernskioldMedia\Fortnox\Contracts\Resources\Crud\Collectable;
use BernskioldMedia\Fortnox\Contracts\Resources\Crud\Createable;
use BernskioldMedia\Fortnox\Contracts\Resources\Crud\Retrievable;
use BernskioldMedia\Fortnox\Contracts\Resources\Crud\Updateable;
use Illuminate\Support\Collection;

class ProductionOrder extends ApiResource
{
    use Collectable;
    use Retrievable;
    use Createable;
    use Updateable;

    /**
     * The articles that a production article consists of.
     */
    public function billOfMaterials(int|string $itemId): Collection
    {
        return Collection::wrap($this->client->get($this->path('billofmaterials', $itemId), $this->query));
    }

    public function updateNote(int|string $id, string $note): object
    {
        return $this->client->patch($this->path($id), ['note' => $note]);
    }

    public function release(int|string $id): object
    {
        return $this->client->put($this->path('release', $id));
    }

    /**
     * Set $force to void the document although Fortnox warns about it.
     */
    public function void(int|string $id, bool $force = false): void
    {
        $this->client->put($this->path('void', $id), query: ['force' => $force ?: null]);
    }

    protected function getEndpoint(): string
    {
        return '/api/warehouse/productionorders-v1';
    }
}
