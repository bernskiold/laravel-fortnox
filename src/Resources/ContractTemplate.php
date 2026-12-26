<?php

namespace BernskioldMedia\Fortnox\Resources;

use BernskioldMedia\Fortnox\Contracts\Resources\Crud\Createable;
use BernskioldMedia\Fortnox\Contracts\Resources\Crud\Readable;
use BernskioldMedia\Fortnox\Contracts\Resources\Crud\Updateable;

class ContractTemplate extends BaseResource
{
    use Readable;
    use Createable;
    use Updateable;

    protected function getEndpoint(): string
    {
        return 'contracttemplates';
    }
}
