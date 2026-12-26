<?php

namespace BernskioldMedia\Fortnox\Resources;

use BernskioldMedia\Fortnox\Contracts\Resources\Crud\Createable;
use BernskioldMedia\Fortnox\Contracts\Resources\Crud\Deleteable;
use BernskioldMedia\Fortnox\Contracts\Resources\Crud\Retrievable;
use BernskioldMedia\Fortnox\Contracts\Resources\Crud\Updateable;
use BernskioldMedia\Fortnox\Responses\ListResponse;

/**
 * The references of customers. Fortnox answers with a list of rows, even for one row.
 */
class CustomerReference extends BaseResource
{
    use Retrievable;
    use Createable;
    use Updateable;
    use Deleteable;

    public function customer(int|string $customerNumber): static
    {
        return $this->search('customer', $customerNumber);
    }

    public function all(): ListResponse
    {
        return new ListResponse($this->client->get($this->getEndpoint(), $this->query)->CustomerReference, 'CustomerReferenceRows');
    }

    protected function record(object $response): object
    {
        return $response->CustomerReference->CustomerReferenceRows[0];
    }

    protected function getEndpoint(): string
    {
        return 'customerreferences';
    }
}
