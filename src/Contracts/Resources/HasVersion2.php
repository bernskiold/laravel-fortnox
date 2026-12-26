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
        return config('fortnox.use_version_2') ? $endpoint.'-v2' : $endpoint;
    }
}
