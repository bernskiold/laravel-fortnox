<?php

namespace BernskioldMedia\Fortnox\Resources;

class EuVatLimitRegulation extends BaseResource
{
    public function get(?int $year = null): object
    {
        return $this->record($this->client->get($this->getEndpoint(), ['year' => $year]));
    }

    protected function getEndpoint(): string
    {
        return 'euvatlimitregulation';
    }

    protected function getSingularKey(): string
    {
        return 'EUVatLimitRegulation';
    }
}
