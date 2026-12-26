<?php

namespace BernskioldMedia\Fortnox\Resources;

use BernskioldMedia\Fortnox\Contracts\Resources\Crud\Deleteable;

/**
 * The files and folders in Fortnox's archive.
 */
class Archive extends BaseResource
{
    use Deleteable;

    /**
     * Use the name of a folder instead of its ID, as in archive()->inFolder('Avtal')->get().
     */
    public function inFolder(string $path): static
    {
        return $this->search('path', $path);
    }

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

    /**
     * The contents of a file from fileAttachments().
     */
    public function downloadAttachment(string $fileId): string
    {
        return $this->client->contents($this->getEndpoint(), ['fileid' => $fileId]);
    }

    /**
     * Deletes the file or the folder, with everything in it.
     */
    public function deletePath(string $path): bool
    {
        return $this->client->delete($this->getEndpoint(), query: ['path' => $path]);
    }

    protected function getEndpoint(): string
    {
        return 'archive';
    }

    protected function getSingularKey(): string
    {
        return 'Folder';
    }
}
