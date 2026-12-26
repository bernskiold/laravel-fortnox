<?php

namespace BernskioldMedia\Fortnox\Resources;

use BernskioldMedia\Fortnox\Contracts\Resources\Crud\Createable;
use BernskioldMedia\Fortnox\Contracts\Resources\Crud\Deleteable;
use BernskioldMedia\Fortnox\Contracts\Resources\Crud\Readable;

class ArticleFileConnection extends BaseResource
{
    use Readable;
    use Createable;
    use Deleteable;

    public function article(int|string $articleNumber): static
    {
        return $this->search('articlenumber', $articleNumber);
    }

    protected function getEndpoint(): string
    {
        return 'articlefileconnections';
    }
}
