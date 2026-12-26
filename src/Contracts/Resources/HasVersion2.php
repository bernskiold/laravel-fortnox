<?php

namespace BernskioldMedia\Fortnox\Contracts\Resources;

/**
 * For resources that Fortnox offers in two versions.
 */
trait HasVersion2
{
    protected string $version = '';

    /**
     * Use version 2 of the endpoint, such as "invoices-v2".
     */
    public function v2(): static
    {
        $this->version = '-v2';

        return $this;
    }
}
