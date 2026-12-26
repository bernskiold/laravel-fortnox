<?php

namespace BernskioldMedia\Fortnox\Resources;

use BernskioldMedia\Fortnox\Contracts\Resources\Crud\Createable;
use BernskioldMedia\Fortnox\Contracts\Resources\Crud\Readable;

class Expense extends BaseResource
{
    use Readable;
    use Createable;

    protected function getEndpoint(): string
    {
        return 'expenses';
    }
}
