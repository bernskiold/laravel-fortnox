<?php

namespace BernskioldMedia\Fortnox\Contracts\Resources\Crud;

trait Updateable
{
    public function update(int|string $id, array $data): object
    {
        return $this->record($this->client->put($this->path($id), $data, $this->query));
    }
}
