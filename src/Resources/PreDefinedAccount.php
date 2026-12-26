<?php

namespace BernskioldMedia\Fortnox\Resources;

use BernskioldMedia\Fortnox\Contracts\Resources\Crud\Readable;
use BernskioldMedia\Fortnox\Contracts\Resources\Crud\Updateable;

class PreDefinedAccount extends BaseResource
{
    use Readable;
    use Updateable;

    protected function getEndpoint(): string
    {
        return 'predefinedaccounts';
    }
}
