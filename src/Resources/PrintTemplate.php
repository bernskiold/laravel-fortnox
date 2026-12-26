<?php

namespace BernskioldMedia\Fortnox\Resources;

use BernskioldMedia\Fortnox\Contracts\Resources\Crud\Listable;

class PrintTemplate extends BaseResource
{
    use Listable;

    /**
     * The document the templates are for, such as 'invoice'.
     */
    public function type(string $type): static
    {
        return $this->search('type', $type);
    }

    protected function getEndpoint(): string
    {
        return 'printtemplates';
    }
}
