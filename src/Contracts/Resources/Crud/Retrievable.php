<?php

namespace BernskioldMedia\Fortnox\Contracts\Resources\Crud;

trait Retrievable
{
    public function get(string|int $id): object
    {
        return $this->record($this->client->get($this->path($id), $this->query));
    }
}
