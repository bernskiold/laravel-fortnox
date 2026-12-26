<?php

namespace BernskioldMedia\Fortnox\Contracts\Resources\Search;

use BernskioldMedia\Fortnox\Responses\ListResponse;
use Carbon\Carbon;

trait SearchesEmployeeDay
{
    public function employee(int|string $id): static
    {
        return $this->search('employeeid', $id);
    }

    public function date(Carbon $date): static
    {
        return $this->search('date', $date->format('Y-m-d'));
    }

    public function getFor(string|int $employeeId, Carbon $date, string $code): ListResponse
    {
        return new ListResponse($this->client->get($this->path($employeeId, $date->format('Y-m-d'), $code)), $this->getPluralKey());
    }
}
