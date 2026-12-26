<?php

namespace BernskioldMedia\Fortnox\Resources;

use BernskioldMedia\Fortnox\Contracts\Resources\Crud\Collectable;
use BernskioldMedia\Fortnox\Contracts\Resources\Crud\Retrievable;

/**
 * Fortnox adds a type by itself when you save a document with a new one.
 */
class CustomDocumentType extends ApiResource
{
    use Collectable;
    use Retrievable;

    /**
     * False when the type already exists.
     */
    public function create(array $data): bool
    {
        return $this->client->post($this->getEndpoint(), $data) === 1;
    }

    protected function getEndpoint(): string
    {
        return '/api/warehouse/documentdeliveries/custom/documenttypes-v1';
    }
}
