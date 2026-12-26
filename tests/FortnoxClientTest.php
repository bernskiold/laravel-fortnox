<?php

use BernskioldMedia\Fortnox\FortnoxClient;
use Illuminate\Http\Client\Request;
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

it('sends lists, booleans and dates the way Fortnox reads them', function () {
    Http::fake(['*' => Http::response(['Invoices' => []])]);

    (new FortnoxClient('token', 'https://api.fortnox.se/3/'))->get('invoices', ['ids' => [1, 2], 'sent' => false, 'name' => 'Å & Co', 'label' => null]);

    Http::assertSent(fn (Request $request) => $request->url() === 'https://api.fortnox.se/3/invoices?ids=1&ids=2&sent=false&name=%C3%85%20%26%20Co');
});

it('keeps a query that is already in the endpoint', function () {
    Http::fake(['*' => Http::response(['Voucher' => []])]);

    (new FortnoxClient('token', 'https://api.fortnox.se/3/'))->post('vouchers?financialyeardate=2025-12-31', ['Voucher' => []], ['a' => 1]);

    Http::assertSent(fn (Request $request) => $request->url() === 'https://api.fortnox.se/3/vouchers?financialyeardate=2025-12-31&a=1');
});

it('reaches the APIs outside the base path and accepts their plain lists', function () {
    Http::fake(['https://api.fortnox.se/api/warehouse/stockpoints-v1' => Http::response([['code' => 'A'], ['code' => 'B']])]);

    $stockPoints = (new FortnoxClient('token', 'https://api.fortnox.se/3/'))->get('/api/warehouse/stockpoints-v1');

    expect($stockPoints)->toHaveCount(2)->and($stockPoints[1]->code)->toBe('B');
});

it('returns null when Fortnox answers without content', function () {
    Http::fake(['*' => Http::response(null, 204)]);

    expect((new FortnoxClient('token', 'https://api.fortnox.se/3/'))->put('/api/warehouse/purchaseorders-v1/7/void'))->toBeNull();
});

it('uploads a file as a form', function () {
    Http::fake(['*' => Http::response(['File' => ['Id' => 'f1']], 201)]);
    $client = new FortnoxClient('token', 'https://api.fortnox.se/3/');

    expect($client->upload('inbox', '%PDF-1.4', 'kvitto.pdf', ['path' => 'inbox_v'], ['type' => 'Receipt'])->File->Id)->toBe('f1');
    $client->post('customers', ['Customer' => ['Name' => 'Acme']]);

    [$upload, $create] = Http::recorded()->map(fn (array $pair) => $pair[0])->all();
    $boundary = str($upload->header('Content-Type')[0])->after('multipart/form-data; boundary=');

    expect($upload->url())->toBe('https://api.fortnox.se/3/inbox?path=inbox_v')
        ->and($upload->header('Authorization'))->toBe(['Bearer token'])
        ->and($upload->body())->toStartWith("--{$boundary}\r\n")->toContain('name="file"; filename="kvitto.pdf"')->toContain('%PDF-1.4')->toContain('name="type"')
        // The upload must not change how later requests are sent.
        ->and($create->header('Content-Type'))->toBe(['application/json'])
        ->and($create->data())->toBe(['Customer' => ['Name' => 'Acme']]);
});
