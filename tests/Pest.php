<?php

use BernskioldMedia\Fortnox\Fortnox;
use BernskioldMedia\Fortnox\FortnoxClient;
use BernskioldMedia\Fortnox\Tests\TestCase;
use Illuminate\Support\Facades\Http;

uses(TestCase::class)->beforeEach(fn () => Http::preventStrayRequests())->in(__DIR__);

/**
 * Call it after Http::fake(), because the client keeps the fakes it starts with.
 */
function fortnox(): Fortnox
{
    return new Fortnox(new FortnoxClient('token', 'https://api.fortnox.se/3/'));
}
