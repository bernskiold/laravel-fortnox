<?php

namespace BernskioldMedia\Fortnox\Resources;

use BernskioldMedia\Fortnox\Contracts\Resources\Crud\Createable;
use BernskioldMedia\Fortnox\Contracts\Resources\Crud\Readable;
use BernskioldMedia\Fortnox\Contracts\Resources\Crud\Updateable;
use BernskioldMedia\Fortnox\Contracts\Resources\Search\SearchesCostCenter;

class Voucher extends BaseResource
{
    use Readable;
    use Createable;
    use Updateable;
    use SearchesCostCenter;

    /**
     * Fortnox identifies a voucher by its series and number, as in get('A', 1) or get('A/1').
     */
    public function get(string|int $id, string|int|null $number = null): object
    {
        return $this->record($this->client->get($this->path(...($number === null ? explode('/', (string) $id) : [$id, $number])), $this->query));
    }

    protected function getEndpoint(): string
    {
        return 'vouchers';
    }
}
