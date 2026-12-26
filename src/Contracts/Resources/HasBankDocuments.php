<?php

namespace BernskioldMedia\Fortnox\Contracts\Resources;

use Carbon\Carbon;
use Illuminate\Support\Collection;

/**
 * What the two kinds of orders to a bank have in common.
 */
trait HasBankDocuments
{
    /**
     * An object with a page of orders and the total_count.
     */
    public function all(): object
    {
        return $this->client->get($this->getEndpoint(), $this->query);
    }

    public function update(string $id, array $data): object
    {
        return $this->client->patch($this->path($id), $data, headers: ['Content-Type' => 'application/json-patch+json']);
    }

    /**
     * The types of the documents that the order has.
     */
    public function documents(string $id): Collection
    {
        return Collection::wrap($this->client->get($this->path($id, 'documents')));
    }

    public function downloadDocument(string $id, string $type): string
    {
        return $this->client->contents($this->path($id, 'documents', $type, 'content'));
    }

    public function createDocument(string $id, string $type, string $contents, string $filename, ?Carbon $inEffect = null): void
    {
        $this->uploadDocument('POST', $id, $type, $contents, $filename, $inEffect);
    }

    protected function uploadDocument(string $method, string $id, string $type, string $contents, string $filename, ?Carbon $inEffect): void
    {
        $fields = array_filter(['type' => $type, 'document_in_effect_date' => $inEffect?->format('Y-m-d')]);

        $this->client->upload($this->path($id, 'documents'), $contents, $filename, fields: $fields, method: $method);
    }
}
