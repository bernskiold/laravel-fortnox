<?php

namespace BernskioldMedia\Fortnox\Resources;

use BernskioldMedia\Fortnox\Contracts\Resources\Crud\Createable;
use BernskioldMedia\Fortnox\Contracts\Resources\Crud\Retrievable;
use BernskioldMedia\Fortnox\Contracts\Resources\Crud\Updateable;

class StockTransfer extends ApiResource
{
    use Retrievable;
    use Createable;
    use Updateable;

    public function release(int|string $id): void
    {
        $this->client->put($this->path($id, 'release'));
    }

    /**
     * Set $force to void the document although Fortnox warns about it.
     */
    public function void(int|string $id, bool $force = false): void
    {
        $this->client->put($this->path($id, 'void'), query: ['force' => $force ?: null]);
    }

    protected function getEndpoint(): string
    {
        return '/api/warehouse/stocktransfer-v1';
    }
}
