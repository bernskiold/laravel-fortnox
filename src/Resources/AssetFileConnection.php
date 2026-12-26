<?php

namespace BernskioldMedia\Fortnox\Resources;

use BernskioldMedia\Fortnox\Contracts\Resources\Crud\Createable;
use BernskioldMedia\Fortnox\Contracts\Resources\Crud\Deleteable;
use BernskioldMedia\Fortnox\Contracts\Resources\Crud\Listable;

class AssetFileConnection extends BaseResource
{
    use Listable;
    use Createable;
    use Deleteable;

    public function asset(int|string $id): static
    {
        return $this->search('assetid', $id);
    }

    /**
     * Fortnox documents this record without its key.
     */
    protected function record(object $response): object
    {
        return $response->AssetFileConnection ?? $response;
    }

    protected function getEndpoint(): string
    {
        return 'assetfileconnections';
    }
}
