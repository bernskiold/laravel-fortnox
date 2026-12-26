<?php

namespace BernskioldMedia\Fortnox\Resources;

class LockedPeriod extends BaseResource
{
    public function get(): object
    {
        return $this->record($this->client->get($this->getEndpoint(), $this->query));
    }

    protected function getEndpoint(): string
    {
        return 'settings/lockedperiod';
    }
}
