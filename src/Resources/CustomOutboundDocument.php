<?php

namespace BernskioldMedia\Fortnox\Resources;

/**
 * Stock delivered by a document in another system. You choose its type and ID.
 */
class CustomOutboundDocument extends ApiResource
{
    public function get(string $type, int|string $id): object
    {
        return $this->client->get($this->path($type, $id));
    }

    /**
     * Creates or updates the document.
     */
    public function save(string $type, int|string $id, array $data): object
    {
        return $this->client->put($this->path($type, $id), $data);
    }

    public function release(string $type, int|string $id): void
    {
        $this->client->put($this->path($type, $id, 'release'));
    }

    /**
     * Set $force to void the document although Fortnox warns about it.
     */
    public function void(string $type, int|string $id, bool $force = false): void
    {
        $this->client->put($this->path($type, $id, 'void'), query: ['force' => $force ?: null]);
    }

    protected function getEndpoint(): string
    {
        return '/api/warehouse/documentdeliveries/custom/outbound-v1';
    }
}
