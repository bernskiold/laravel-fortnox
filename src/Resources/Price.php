<?php

namespace BernskioldMedia\Fortnox\Resources;

use BernskioldMedia\Fortnox\Contracts\Resources\Crud\Createable;
use BernskioldMedia\Fortnox\Contracts\Resources\Crud\Listable;
use BernskioldMedia\Fortnox\Responses\ListResponse;

/**
 * Fortnox identifies a price by its price list, article and from quantity.
 */
class Price extends BaseResource
{
    use Listable;
    use Createable;

    /**
     * All prices of an article in a price list.
     */
    public function forArticle(string $priceList, int|string $articleNumber): ListResponse
    {
        return new ListResponse($this->client->get($this->path('sublist', $priceList, $articleNumber), $this->query), $this->getPluralKey());
    }

    /**
     * The article's first price when the from quantity is left out.
     */
    public function get(string $priceList, int|string $articleNumber, int|float|null $fromQuantity = null): object
    {
        return $this->record($this->client->get($this->path(...array_filter([$priceList, $articleNumber, $fromQuantity], fn (mixed $part) => $part !== null)), $this->query));
    }

    /**
     * The article's first price when the from quantity is left out.
     */
    public function update(string $priceList, int|string $articleNumber, array $data, int|float|null $fromQuantity = null): object
    {
        return $this->record($this->client->put($this->path(...array_filter([$priceList, $articleNumber, $fromQuantity], fn (mixed $part) => $part !== null)), $data));
    }

    public function delete(string $priceList, int|string $articleNumber, int|float $fromQuantity): bool
    {
        return $this->client->delete($this->path($priceList, $articleNumber, $fromQuantity));
    }

    protected function getEndpoint(): string
    {
        return 'prices';
    }
}
