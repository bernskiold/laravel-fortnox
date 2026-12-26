<?php

namespace BernskioldMedia\Fortnox\Resources;

use Illuminate\Support\Collection;

/**
 * For developers: your published integrations.
 */
class Integration extends ApiResource
{
    public function ratings(?string $integrationId = null, bool $onlyUnanswered = false): Collection
    {
        return Collection::wrap($this->client->get($this->path('ratings-v1'), ['integrationId' => $integrationId, 'includeOnlyUnrespondedRatings' => $onlyUnanswered ?: null]));
    }

    public function sales(string $id): Collection
    {
        return Collection::wrap($this->client->get($this->path('sales-v1', $id), []));
    }

    public function users(string $id, int|string $tenantId): Collection
    {
        return Collection::wrap($this->client->get($this->path('users', 'users-v1', $id, $tenantId), []));
    }

    protected function getEndpoint(): string
    {
        return '/api/integration-developer';
    }
}
