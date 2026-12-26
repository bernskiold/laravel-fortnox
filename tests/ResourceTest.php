<?php

use Illuminate\Http\Client\Request;
use Illuminate\Support\Facades\Http;

it('reads the page information of a list', function () {
    Http::fake(['*/customers?page=2' => Http::response(['MetaInformation' => ['@TotalResources' => 250, '@TotalPages' => 3, '@CurrentPage' => 2], 'Customers' => [['Name' => 'Acme']]])]);

    $customers = fortnox()->customers()->page(2)->all();

    expect($customers)->totalRecords->toBe(250)->totalPages->toBe(3)->hasMore()->toBeTrue()->and($customers->get()->first()->Name)->toBe('Acme');
});

it('reads a list that Fortnox sends without page information', function () {
    Http::fake(['*/accountcharts' => Http::response(['AccountCharts' => [['Name' => 'Bas 2026'], ['Name' => 'Bas 2025']]])]);

    expect(fortnox()->accountCharts()->all())->totalRecords->toBe(2)->hasMore()->toBeFalse()->get()->toHaveCount(2);
});

it('returns an invoice preview as a PDF', function () {
    Http::fake(['*/invoices-v2/7/preview' => Http::response('%PDF-1.4', headers: ['Content-Type' => 'application/pdf'])]);

    expect(fortnox()->invoices()->preview(7))->toBe('%PDF-1.4');
});

it('sends the query with a new record', function () {
    Http::fake(['*' => Http::response(['Voucher' => ['VoucherNumber' => 1]], 201)]);

    expect(fortnox()->vouchers()->financialYear(3)->create(['Voucher' => ['Description' => 'Test']])->VoucherNumber)->toBe(1);

    Http::assertSent(fn (Request $request) => $request->method() === 'POST' && $request->url() === 'https://api.fortnox.se/3/vouchers?financialyear=3' && $request->data() === ['Voucher' => ['Description' => 'Test']]);
});

it('escapes a record number', function () {
    Http::fake(['*' => Http::response(['Customer' => ['Name' => 'Acme']])]);

    fortnox()->customers()->get('A/1 #2');

    Http::assertSent(fn (Request $request) => $request->url() === 'https://api.fortnox.se/3/customers/A%2F1%20%232');
});

it('gets a voucher by its series and number', function (array $id) {
    Http::fake(['https://api.fortnox.se/3/vouchers/A/12?financialyear=3' => Http::response(['Voucher' => ['VoucherNumber' => 12]])]);

    expect(fortnox()->vouchers()->financialYear(3)->get(...$id)->VoucherNumber)->toBe(12);
})->with([[['A', 12]], [['A/12']]]);
