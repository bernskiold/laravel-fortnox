<?php

namespace BernskioldMedia\Fortnox\Resources;

use BernskioldMedia\Fortnox\Contracts\Resources\Crud\Collectable;

/**
 * All manual deliveries. Change them with manualInboundDeliveries() and manualOutboundDeliveries().
 */
class ManualDelivery extends ApiResource
{
    use Collectable;

    protected function getEndpoint(): string
    {
        return '/api/warehouse/deliveries-v1';
    }
}
