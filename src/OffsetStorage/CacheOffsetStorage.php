<?php

namespace BernskioldMedia\Fortnox\OffsetStorage;

use BernskioldMedia\Fortnox\Contracts\EventOffsetStorage;
use Illuminate\Support\Facades\Cache;

class CacheOffsetStorage implements EventOffsetStorage
{
    protected const CACHE_KEY = 'fortnox.event_offsets';

    public function getOffsets(): array
    {
        return Cache::get(self::CACHE_KEY, []);
    }

    public function storeOffset(string $topic, string $offset): void
    {
        Cache::forever(self::CACHE_KEY, [...$this->getOffsets(), $topic => $offset]);
    }

    public function deleteOffsets(): void
    {
        Cache::forget(self::CACHE_KEY);
    }
}
