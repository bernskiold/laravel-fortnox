<?php

namespace BernskioldMedia\Fortnox\Resources;

use BernskioldMedia\Fortnox\Contracts\Resources\Crud\Deleteable;
use BernskioldMedia\Fortnox\Contracts\Resources\Crud\Updateable;
use Illuminate\Support\Collection;

/**
 * Files attached to invoices, offers, orders and other documents.
 * The entity types are Fortnox's, such as F for invoices, OF for offers and O for orders.
 */
class FileAttachment extends ApiResource
{
    use Updateable;
    use Deleteable;

    public function for(string $entityType, int|string ...$entityIds): Collection
    {
        return Collection::wrap($this->client->get($this->getEndpoint(), ['entitytype' => $entityType, 'entityid' => $entityIds]));
    }

    /**
     * The number of attachments per entity.
     */
    public function counts(string $entityType, int|string ...$entityIds): Collection
    {
        return Collection::wrap($this->client->get($this->path('numberofattachments'), ['entitytype' => $entityType, 'entityids' => $entityIds]));
    }

    /**
     * @param  list<array{entityId: int, entityType: string, fileId: string, includeOnSend?: bool}>  $attachments
     */
    public function attach(array $attachments): Collection
    {
        return Collection::wrap($this->client->post($this->getEndpoint(), $attachments));
    }

    /**
     * Throws an exception when Fortnox cannot send the attachments with the document.
     *
     * @param  list<array{entityId: int, entityType: string, fileId: string, includeOnSend?: bool}>  $attachments
     */
    public function validateIncludedOnSend(array $attachments): void
    {
        $this->client->post($this->path('validateincludedonsend'), $attachments);
    }

    protected function getEndpoint(): string
    {
        return '/api/fileattachments/attachments-v1';
    }
}
