<?php

namespace BernskioldMedia\Fortnox\Resources;

use BernskioldMedia\Fortnox\Contracts\Resources\Crud\Collectable;
use BernskioldMedia\Fortnox\Contracts\Resources\Crud\Createable;
use BernskioldMedia\Fortnox\Contracts\Resources\Crud\Retrievable;

/**
 * Fortnox adds a type by itself when you save a document with a new one.
 */
class CustomDocumentType extends ApiResource
{
    use Collectable;
    use Retrievable;
    use Createable;

    protected function getEndpoint(): string
    {
        return '/api/warehouse/documentdeliveries/custom/documenttypes-v1';
    }
}
