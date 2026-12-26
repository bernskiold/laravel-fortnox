<?php

namespace BernskioldMedia\Fortnox\Resources;

/**
 * Whether the company has activated the warehouse.
 */
class WarehouseStatus extends ApiResource
{
    public function get(): object
    {
        return $this->client->get($this->getEndpoint());
    }

    protected function getEndpoint(): string
    {
        return '/api/warehouse/tenants-v4';
    }
}
