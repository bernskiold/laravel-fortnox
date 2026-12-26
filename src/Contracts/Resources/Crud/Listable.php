<?php

namespace BernskioldMedia\Fortnox\Contracts\Resources\Crud;

use BernskioldMedia\Fortnox\Responses\ListResponse;

trait Listable
{
    public function all(): ListResponse
    {
        return new ListResponse($this->client->get($this->getEndpoint(), $this->query), $this->getPluralKey());
    }
}
