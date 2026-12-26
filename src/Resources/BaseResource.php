<?php

namespace BernskioldMedia\Fortnox\Resources;

use BernskioldMedia\Fortnox\Contracts\Resources\Filters\FiltersFinancialYear;
use BernskioldMedia\Fortnox\Contracts\Resources\Filters\FiltersLastModified;
use BernskioldMedia\Fortnox\Contracts\Resources\Filters\HasPagination;
use BernskioldMedia\Fortnox\Contracts\Resources\Filters\Searchable;
use BernskioldMedia\Fortnox\Contracts\Resources\Sortable;
use BernskioldMedia\Fortnox\FortnoxClient;
use Illuminate\Support\Str;
use ReflectionClass;

abstract class BaseResource
{
    use Sortable;
    use Searchable;
    use HasPagination;
    use FiltersLastModified;
    use FiltersFinancialYear;

    public array $query = [];
    protected string $endpoint;

    public function __construct(
        public FortnoxClient $client
    ) {
    }

    abstract protected function getEndpoint(): string;

    /**
     * The endpoint followed by the given parts, such as "invoices/7/bookkeep".
     */
    protected function path(int|float|string ...$parts): string
    {
        return implode('/', [$this->getEndpoint(), ...array_map(fn (int|float|string $part): string => rawurlencode((string) $part), $parts)]);
    }

    /**
     * The record in an answer, which Fortnox wraps in a key with its name.
     */
    protected function record(object $response): object
    {
        return $response->{$this->getSingularKey()};
    }

    protected function getSingularKey(): string
    {
        return Str::studly((new ReflectionClass($this))->getShortName());
    }

    protected function getPluralKey(): string
    {
        return Str::pluralStudly($this->getSingularKey());
    }
}
