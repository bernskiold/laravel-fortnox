<?php

namespace BernskioldMedia\Fortnox\Contracts\Resources\Crud;

use Illuminate\Support\Collection;

/**
 * For the "/api/" endpoints, which answer with the records and no page information.
 */
trait Collectable
{
    /**
     * @return Collection<int, object>
     */
    public function all(): Collection
    {
        return Collection::wrap($this->client->get($this->getEndpoint(), $this->query));
    }
}
