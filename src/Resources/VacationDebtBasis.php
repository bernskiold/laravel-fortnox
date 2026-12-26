<?php

namespace BernskioldMedia\Fortnox\Resources;

class VacationDebtBasis extends BaseResource
{
    public function get(int $year, int $month): object
    {
        return $this->record($this->client->get($this->path($year, $month)));
    }

    protected function getEndpoint(): string
    {
        return 'vacationdebtbasis';
    }
}
