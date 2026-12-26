<?php

namespace BernskioldMedia\Fortnox\Resources;

use BernskioldMedia\Fortnox\Contracts\Resources\Crud\Collectable;
use Carbon\Carbon;

/**
 * Registered time and absence.
 */
class TimeRegistration extends ApiResource
{
    use Collectable;

    public function from(Carbon $date): static
    {
        return $this->search('fromDate', $date->format('Y-m-d'));
    }

    public function to(Carbon $date): static
    {
        return $this->search('toDate', $date->format('Y-m-d'));
    }

    protected function getEndpoint(): string
    {
        return '/api/time/registrations-v2';
    }
}
