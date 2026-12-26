<?php

namespace BernskioldMedia\Fortnox\Contracts;

/**
 * Remembers the last event handled per topic, so Fortnox can replay what came
 * after it when the listener has been away.
 */
interface EventOffsetStorage
{
    /**
     * @return array<string, string> The offsets, by topic.
     */
    public function getOffsets(): array;

    public function storeOffset(string $topic, string $offset): void;

    /**
     * Offsets belong to one Fortnox company, so delete them when disconnecting it.
     */
    public function deleteOffsets(): void;
}
