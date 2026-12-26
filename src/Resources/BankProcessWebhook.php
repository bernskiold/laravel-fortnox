<?php

namespace BernskioldMedia\Fortnox\Resources;

use BernskioldMedia\Fortnox\Contracts\Resources\Crud\Createable;
use BernskioldMedia\Fortnox\Contracts\Resources\Crud\Deleteable;
use BernskioldMedia\Fortnox\Contracts\Resources\Crud\Retrievable;
use Illuminate\Support\Collection;

/**
 * For banks: calls to your application when an order changes.
 */
class BankProcessWebhook extends ApiResource
{
    use Retrievable;
    use Createable;
    use Deleteable;

    public function all(): Collection
    {
        return collect($this->client->get($this->getEndpoint())->webhooks);
    }

    public function update(string $id, array $data): object
    {
        return $this->client->patch($this->path($id), $data);
    }

    /**
     * Asks Fortnox to send a call with test data.
     */
    public function evaluate(string $id): void
    {
        $this->client->post($this->path($id, 'evaluate'));
    }

    protected function getEndpoint(): string
    {
        return '/api/bank-process-webhooks/v1';
    }
}
