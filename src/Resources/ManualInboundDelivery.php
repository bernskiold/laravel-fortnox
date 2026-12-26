<?php

namespace BernskioldMedia\Fortnox\Resources;

use BernskioldMedia\Fortnox\Contracts\Resources\Crud\Createable;
use BernskioldMedia\Fortnox\Contracts\Resources\Crud\Retrievable;
use BernskioldMedia\Fortnox\Contracts\Resources\Crud\Updateable;
use Carbon\Carbon;

class ManualInboundDelivery extends ApiResource
{
    use Retrievable;
    use Createable;
    use Updateable;

    /**
     * Also works after the release, when the rest is locked.
     */
    public function updateNote(int|string $id, string $note): void
    {
        $this->client->patch($this->path($id), ['note' => $note]);
    }

    public function release(int|string $id): void
    {
        $this->client->put($this->path($id, 'release'));
    }

    /**
     * Set $force to void the document although Fortnox warns about it.
     */
    public function void(int|string $id, ?Carbon $date = null, bool $force = false): void
    {
        $this->client->put($this->path($id, 'void'), query: ['customVoidDate' => $date?->format('Y-m-d'), 'force' => $force ?: null]);
    }

    protected function getEndpoint(): string
    {
        return '/api/warehouse/deliveries-v1/inbounddeliveries';
    }
}
