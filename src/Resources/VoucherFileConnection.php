<?php

namespace BernskioldMedia\Fortnox\Resources;

use BernskioldMedia\Fortnox\Contracts\Resources\Crud\Createable;
use BernskioldMedia\Fortnox\Contracts\Resources\Crud\Deleteable;
use BernskioldMedia\Fortnox\Contracts\Resources\Crud\Readable;

class VoucherFileConnection extends BaseResource
{
    use Readable;
    use Createable;
    use Deleteable;

    /**
     * Only the files of one voucher.
     */
    public function voucher(string $series, int|string $number, ?int $financialYear = null): static
    {
        return $this->search('voucherseries', $series)->search('vouchernumber', $number)->search('voucheryear', $financialYear);
    }

    protected function getEndpoint(): string
    {
        return 'voucherfileconnections';
    }
}
