<?php

namespace BernskioldMedia\Fortnox\Resources;

use BernskioldMedia\Fortnox\Contracts\Resources\Crud\Collectable;
use BernskioldMedia\Fortnox\Contracts\Resources\Crud\Createable;
use BernskioldMedia\Fortnox\Contracts\Resources\Crud\Retrievable;
use Illuminate\Support\Collection;

/**
 * Contracts in Fortnox's recurring billing. A change needs the etag() of the version you read,
 * and Fortnox rejects it when someone has changed the contract since.
 */
class Recurring extends ApiResource
{
    use Collectable;
    use Retrievable;
    use Createable;

    /**
     * These lists are one value with commas, not a repeated parameter.
     */
    public function search(string $field, mixed $value): static
    {
        $this->query[$field] = is_array($value) ? implode(',', $value) : $value;

        return $this;
    }

    public function sortBy(string $field, string $order = 'asc'): static
    {
        return $this->search('sortby', $field)->search('order', strtoupper($order));
    }

    public function etag(string $id): string
    {
        return $this->client->send('GET', $this->path($id))->header('ETag');
    }

    /**
     * Replaces all fields that can be changed.
     */
    public function update(string $id, array $data, string $etag): object
    {
        return $this->client->put($this->path($id), $data, headers: ['If-Match' => $etag]);
    }

    /**
     * Changes only some fields.
     *
     * @param  list<array{op: 'add'|'remove'|'replace', path: string, value?: mixed}>  $operations
     */
    public function patch(string $id, array $operations, string $etag): object
    {
        return $this->client->patch($this->path($id), $operations, headers: ['If-Match' => $etag]);
    }

    public function deviations(string $id): Collection
    {
        return Collection::wrap($this->client->get($this->path($id, 'deviations'), $this->query));
    }

    public function deviation(string $id, string $deviationId): object
    {
        return $this->client->get($this->path($id, 'deviations', $deviationId));
    }

    public function labels(string $id): Collection
    {
        return Collection::wrap($this->client->get($this->path($id, 'labels'), $this->query));
    }

    protected function getEndpoint(): string
    {
        return '/api/recurring-billing/recurrings-v1';
    }
}
