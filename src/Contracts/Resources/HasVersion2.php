<?php

namespace BernskioldMedia\Fortnox\Contracts\Resources;

/**
 * For resources that Fortnox offers in two versions.
 */
trait HasVersion2
{
    /**
     * The endpoint in the version chosen in the config, such as "invoices-v2".
     */
    protected function versioned(string $endpoint): string
    {
        return (int) config('fortnox.version') === 1 ? $endpoint : $endpoint.'-v2';
    }
}
