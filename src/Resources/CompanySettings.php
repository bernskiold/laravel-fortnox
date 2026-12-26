<?php

namespace BernskioldMedia\Fortnox\Resources;

class CompanySettings extends BaseResource
{
    public function get(): object
    {
        return $this->record($this->client->get($this->getEndpoint(), $this->query));
    }

    protected function getEndpoint(): string
    {
        return 'settings/company';
    }
}
