<?php

namespace BernskioldMedia\Fortnox\Resources;

/**
 * The senders that may send files to the inbox by email.
 */
class EmailSender extends BaseResource
{
    /**
     * An object with the lists TrustedSenders and RejectedSenders.
     */
    public function all(): object
    {
        return $this->client->get($this->getEndpoint())->EmailSenders;
    }

    /**
     * Null when Fortnox answers without content.
     */
    public function trust(string $email): ?object
    {
        return $this->client->post($this->path('trusted'), ['TrustedSender' => ['Email' => $email]])->TrustedSender ?? null;
    }

    public function deleteTrusted(int|string $id): bool
    {
        return $this->client->delete($this->path('trusted', $id));
    }

    protected function getEndpoint(): string
    {
        return 'emailsenders';
    }
}
