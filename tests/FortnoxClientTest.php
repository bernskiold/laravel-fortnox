<?php

use BernskioldMedia\Fortnox\FortnoxClient;
use Illuminate\Http\Client\RequestException;
use Illuminate\Support\Facades\Http;

it('reports a delete that Fortnox answers without content as done', function () {
    Http::fake(['*/customers/1' => Http::response(null, 204)]);

    expect((new FortnoxClient('token', 'https://api.fortnox.se/3/'))->delete('customers/1'))->toBeTrue();
});

it('throws when Fortnox refuses a delete', function () {
    Http::fake(['*/customers/1' => Http::response(['ErrorInformation' => ['message' => 'Kunden används.']], 400)]);

    (new FortnoxClient('token', 'https://api.fortnox.se/3/'))->delete('customers/1');
})->throws(RequestException::class);
