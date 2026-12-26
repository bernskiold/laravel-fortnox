<?php

namespace BernskioldMedia\Fortnox\Resources;

use BernskioldMedia\Fortnox\Contracts\Resources\Crud\Createable;
use BernskioldMedia\Fortnox\Contracts\Resources\Crud\Deleteable;
use BernskioldMedia\Fortnox\Contracts\Resources\Crud\Readable;
use BernskioldMedia\Fortnox\Contracts\Resources\Crud\Updateable;
use BernskioldMedia\Fortnox\Contracts\Resources\Filters\FiltersFilter;

class TaxReduction extends BaseResource
{
    use Readable;
    use Createable;
    use Updateable;
    use Deleteable;
    use FiltersFilter;

    protected function getEndpoint(): string
    {
        return 'taxreductions';
    }
}
