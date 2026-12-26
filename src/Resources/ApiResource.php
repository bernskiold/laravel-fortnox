<?php

namespace BernskioldMedia\Fortnox\Resources;

/**
 * A resource in one of Fortnox's newer APIs, under "/api/". They answer with
 * the record itself, not wrapped in a key.
 */
abstract class ApiResource extends BaseResource
{
    protected function record(object $response): object
    {
        return $response;
    }
}
