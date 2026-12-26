<?php

namespace BernskioldMedia\Fortnox\Resources;

/**
 * The user, or the service account, that the access token belongs to.
 */
class Me extends BaseResource
{
    public function get(): object
    {
        return $this->record($this->client->get($this->getEndpoint(), $this->query));
    }

    protected function getEndpoint(): string
    {
        return 'me';
    }
}
