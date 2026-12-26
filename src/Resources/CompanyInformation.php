<?php

namespace BernskioldMedia\Fortnox\Resources;

/**
 * The registered details of the connected company.
 */
class CompanyInformation extends BaseResource
{
    public function get(): object
    {
        return $this->record($this->client->get($this->getEndpoint(), $this->query));
    }

    protected function getEndpoint(): string
    {
        return 'companyinformation';
    }
}
