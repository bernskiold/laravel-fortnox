<?php

namespace BernskioldMedia\Fortnox\Resources;

use BernskioldMedia\Fortnox\Contracts\Resources\Crud\Createable;
use BernskioldMedia\Fortnox\Contracts\Resources\Crud\Readable;
use BernskioldMedia\Fortnox\Contracts\Resources\Crud\Updateable;
use BernskioldMedia\Fortnox\Responses\ListResponse;
use Carbon\Carbon;

class Asset extends BaseResource
{
    use Readable;
    use Createable;
    use Updateable;

    /**
     * The assets to depreciate until the date.
     */
    public function toDepreciate(Carbon $until): ListResponse
    {
        return new ListResponse($this->client->get($this->path('depreciations', $until->format('Y-m-d')), $this->query), 'Assets');
    }

    /**
     * Returns the vouchers that Fortnox created.
     */
    public function depreciate(array $data): ListResponse
    {
        return new ListResponse($this->client->post($this->path('depreciate'), $data), 'AssetsDepreciation');
    }

    public function changeOpeningBalance(int|string $id, array $data): object
    {
        return $this->record($this->client->put($this->path('changeob', $id), $data));
    }

    public function writeUp(int|string $id, array $data): object
    {
        return $this->record($this->client->put($this->path('writeup', $id), $data));
    }

    public function writeDown(int|string $id, array $data): object
    {
        return $this->record($this->client->put($this->path('writedown', $id), $data));
    }

    public function sell(int|string $id, array $data): object
    {
        return $this->record($this->client->put($this->path('sell', $id), $data));
    }

    public function scrap(int|string $id, array $data): object
    {
        return $this->record($this->client->put($this->path('scrap', $id), $data));
    }

    /**
     * Fortnox voids an active asset instead. Set the date with ['Asset' => ['Date' => '2026-12-31']].
     */
    public function delete(int|string $id, array $data = []): bool
    {
        return $this->client->delete($this->path($id), $data);
    }

    protected function getEndpoint(): string
    {
        return 'assets';
    }

    protected function getSingularKey(): string
    {
        return 'Assets';
    }
}
