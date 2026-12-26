<?php

namespace BernskioldMedia\Fortnox\Resources;

use BernskioldMedia\Fortnox\Contracts\Resources\Crud\Createable;
use BernskioldMedia\Fortnox\Contracts\Resources\Crud\Deleteable;
use BernskioldMedia\Fortnox\Contracts\Resources\Crud\Readable;
use BernskioldMedia\Fortnox\Contracts\Resources\Crud\Updateable;
use BernskioldMedia\Fortnox\Contracts\Resources\Filters\FiltersFilter;
use BernskioldMedia\Fortnox\Contracts\Resources\HasVersion2;

class Article extends BaseResource
{
    use Readable;
    use Createable;
    use Updateable;
    use Deleteable;
    use FiltersFilter;
    use HasVersion2;

    public function active(): static
    {
        return $this->filter('active');
    }

    public function inactive(): static
    {
        return $this->filter('inactive');
    }

    /**
     * The prices of all articles in one or more bundles. Bundles only exist in version 2.
     */
    public function calculateBundlePrices(array $data): object
    {
        return $this->record($this->client->post('articles-v2/calculatebundleprices', $data));
    }

    protected function getEndpoint(): string
    {
        return $this->versioned('articles');
    }
}
