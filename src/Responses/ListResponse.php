<?php

namespace BernskioldMedia\Fortnox\Responses;

use Illuminate\Support\Collection;

class ListResponse
{
    public int $totalRecords;
    public int $totalPages;
    public int $currentPage;
    protected Collection $data;

    public function __construct(object $raw, string $dataKey)
    {
        $this->data = collect($raw->{$dataKey});

        // Fortnox leaves out the page information for lists it always gives in full.
        $this->totalRecords = $raw->MetaInformation->{"@TotalResources"} ?? $this->data->count();
        $this->totalPages = $raw->MetaInformation->{"@TotalPages"} ?? 1;
        $this->currentPage = $raw->MetaInformation->{"@CurrentPage"} ?? 1;
    }

    public function hasMore(): bool
    {
        return $this->currentPage < $this->totalPages;
    }

    public function get(): Collection
    {
        return $this->data;
    }
}
