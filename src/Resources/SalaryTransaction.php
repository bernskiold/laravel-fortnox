<?php

namespace BernskioldMedia\Fortnox\Resources;

use BernskioldMedia\Fortnox\Contracts\Resources\Crud\Createable;
use BernskioldMedia\Fortnox\Contracts\Resources\Crud\Deleteable;
use BernskioldMedia\Fortnox\Contracts\Resources\Crud\Readable;
use BernskioldMedia\Fortnox\Contracts\Resources\Crud\Updateable;
use Carbon\Carbon;

class SalaryTransaction extends BaseResource
{
    use Readable;
    use Createable;
    use Updateable;
    use Deleteable;

    public function employee(int|string $id): static
    {
        return $this->search('employeeId', $id);
    }

    public function date(Carbon $date): static
    {
        return $this->search('date', $date->format('Y-m-d'));
    }

    protected function getEndpoint(): string
    {
        return 'salarytransactions';
    }
}
