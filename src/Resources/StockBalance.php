<?php

namespace BernskioldMedia\Fortnox\Resources;

use BernskioldMedia\Fortnox\Contracts\Resources\Crud\Collectable;

class StockBalance extends ApiResource
{
    use Collectable;

    public function items(int|string ...$itemIds): static
    {
        return $this->search('itemIds', $itemIds);
    }

    public function stockPoints(string ...$codes): static
    {
        return $this->search('stockPointCodes', $codes);
    }

    protected function getEndpoint(): string
    {
        return '/api/warehouse/status-v1/stockbalance';
    }
}
