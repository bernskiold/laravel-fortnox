<?php

namespace BernskioldMedia\Fortnox\Resources;

use BernskioldMedia\Fortnox\Contracts\Resources\Crud\Collectable;
use BernskioldMedia\Fortnox\Contracts\Resources\Crud\Createable;
use BernskioldMedia\Fortnox\Contracts\Resources\Crud\Retrievable;
use BernskioldMedia\Fortnox\Contracts\Resources\Crud\Updateable;
use Illuminate\Support\Collection;

class PurchaseOrder extends ApiResource
{
    use Collectable;
    use Retrievable;
    use Createable;
    use Updateable;

    /**
     * The list as a CSV file.
     */
    public function csv(): string
    {
        return $this->client->contents($this->path('csv'), $this->query);
    }

    /**
     * Changes only the given fields.
     */
    public function partialUpdate(int|string $id, array $data): object
    {
        return $this->client->patch($this->path($id, 'partial'), $data);
    }

    /**
     * Emails the order to the supplier.
     */
    public function send(int|string $id, array $email): void
    {
        $this->client->post($this->path($id, 'send'), $email);
    }

    /**
     * @param  list<int>  $ids
     */
    public function sendMany(array $ids): void
    {
        $this->client->post($this->path('sendpurchaseorders'), $ids);
    }

    public function setResponse(int|string $id, string $state): object
    {
        return $this->client->put($this->path($id, 'response'), ['responseState' => $state]);
    }

    /**
     * @param  list<int>  $ids
     */
    public function setResponses(array $ids, string $state): Collection
    {
        return Collection::wrap($this->client->put($this->path('response'), ['responseState' => $state], ['ids' => $ids]));
    }

    /**
     * The documents that are matched with the order.
     */
    public function matches(int|string $id): Collection
    {
        return Collection::wrap($this->client->get($this->path($id, 'matches'), []));
    }

    public function notes(int|string $id): Collection
    {
        return Collection::wrap($this->client->get($this->path($id, 'notes'), []));
    }

    public function complete(int|string $id): void
    {
        $this->client->put($this->path($id, 'complete'));
    }

    /**
     * Treats the order as fully received.
     */
    public function completeDropship(int|string $id): object
    {
        return $this->client->put($this->path($id, 'dropshipcomplete'));
    }

    public function void(int|string $id): void
    {
        $this->client->put($this->path($id, 'void'));
    }

    protected function getEndpoint(): string
    {
        return '/api/warehouse/purchaseorders-v1';
    }
}
