<?php

namespace BernskioldMedia\Fortnox\Resources;

use BernskioldMedia\Fortnox\Contracts\Resources\Crud\Deleteable;

/**
 * The files waiting in Fortnox's inbox. Its folders have fixed IDs, such as inbox_v for vouchers.
 */
class Inbox extends BaseResource
{
    use Deleteable;

    /**
     * A folder with its files and folders, or the root folder.
     */
    public function get(int|string|null $id = null): object
    {
        return $this->record($this->client->get($id === null ? $this->getEndpoint() : $this->path($id), $this->query));
    }

    /**
     * The contents of a file.
     */
    public function download(int|string $id): string
    {
        return $this->client->contents($this->path($id));
    }

    /**
     * Goes to the root folder unless a path or a folder ID is given.
     */
    public function upload(string $contents, string $filename, ?string $path = null, ?string $folderId = null): object
    {
        return $this->client->upload($this->getEndpoint(), $contents, $filename, ['path' => $path, 'folderid' => $folderId])->File;
    }

    protected function getEndpoint(): string
    {
        return 'inbox';
    }

    protected function getSingularKey(): string
    {
        return 'Folder';
    }
}
