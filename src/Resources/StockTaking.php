<?php

namespace BernskioldMedia\Fortnox\Resources;

use BernskioldMedia\Fortnox\Contracts\Resources\Crud\Collectable;
use BernskioldMedia\Fortnox\Contracts\Resources\Crud\Createable;
use BernskioldMedia\Fortnox\Contracts\Resources\Crud\Deleteable;
use BernskioldMedia\Fortnox\Contracts\Resources\Crud\Retrievable;
use BernskioldMedia\Fortnox\Contracts\Resources\Crud\Updateable;
use Illuminate\Support\Collection;

/**
 * Choose rows with search(), as in stockTakings()->search('itemIds', ['1', '2'])->addMatchingRows(7).
 */
class StockTaking extends ApiResource
{
    use Collectable;
    use Retrievable;
    use Createable;
    use Updateable;
    use Deleteable;

    /**
     * The rows that can be added.
     */
    public function candidates(int|string $id): Collection
    {
        return Collection::wrap($this->client->get($this->path($id, 'candidates'), $this->query));
    }

    public function rows(int|string $id): Collection
    {
        return Collection::wrap($this->client->get($this->path($id, 'rows'), $this->query));
    }

    public function addRows(int|string $id, array $rows): void
    {
        $this->client->post($this->path($id, 'rows'), $rows);
    }

    /**
     * Adds all candidates that match the search. Returns their number.
     */
    public function addMatchingRows(int|string $id): int
    {
        return (int) $this->client->send('POST', $this->path($id, 'addrows'), $this->query)->body();
    }

    /**
     * Deletes all rows that match the search, or every row without one. Returns their number.
     */
    public function deleteMatchingRows(int|string $id): int
    {
        return (int) $this->client->send('DELETE', $this->path($id, 'rows'), $this->query)->body();
    }

    public function deleteRow(int|string $id, int|string $rowId): int
    {
        return (int) $this->client->send('DELETE', $this->path($id, 'rows', $rowId))->body();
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
        return '/api/warehouse/stocktaking-v1';
    }
}
