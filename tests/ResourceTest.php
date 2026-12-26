<?php

use Carbon\Carbon;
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

it('puts simple values in the body Fortnox expects', function () {
    Http::fake(['*/commentlog' => Http::response(['SupplierInvoiceCommentLog' => ['Id' => 'c1']], 201), '*/pause' => Http::response(['NoxFinansInvoice' => ['Status' => 'PAUSED']])]);

    expect(fortnox()->supplierInvoices()->addComment(7, 'Godkänd')->Id)->toBe('c1')
        ->and(fortnox()->noxFinansInvoices()->pause(7, Carbon::parse('2026-03-31 12:00'))->Status)->toBe('PAUSED')
        ->and(Http::recorded()->map(fn (array $pair) => $pair[0]->data())->all())->toBe([
            ['SupplierInvoiceCommentLog' => ['Comment' => 'Godkänd']],
            ['NoxFinansInvoice' => ['PausedUntilDate' => '2026-03-31']],
        ]);
});

it('downloads the contents of a file', function () {
    Http::fake(['*/3/archive/f1' => Http::response('from archive'), '*/3/inbox/f1' => Http::response('from inbox'), '*/3/archive?fileid=f1' => Http::response('attached')]);

    expect(fortnox()->archive()->download('f1'))->toBe('from archive')
        ->and(fortnox()->inbox()->download('f1'))->toBe('from inbox')
        ->and(fortnox()->archive()->downloadAttachment('f1'))->toBe('attached');
});

it('completes incoming goods with the date as the whole body', function () {
    Http::fake(['*' => Http::response(null, 204)]);

    fortnox()->incomingGoods()->complete(7, Carbon::parse('2026-03-31'));
    fortnox()->purchaseOrders()->setResponses([7, 8], 'ACCEPTED');
    fortnox()->purchaseOrders()->sendMany([7, 8]);

    expect(Http::recorded()->map(fn (array $pair) => $pair[0]->body())->all())->toBe(['"2026-03-31"', '{"responseState":"ACCEPTED"}', '[7,8]']);
});

it('changes a recurring only in the version that was read', function () {
    Http::fake(['*' => Http::response(['id' => 'r1'], headers: ['ETag' => '"v3"'])]);
    $recurrings = fortnox()->recurrings();

    $recurrings->patch('r1', [['op' => 'replace', 'path' => '/project_id', 'value' => '12']], $recurrings->etag('r1'));

    Http::assertSent(fn (Request $request) => $request->method() === 'PATCH' && $request->header('If-Match') === ['"v3"'] && $request->header('Content-Type') === ['application/json']);
});

it('sends changes and documents to a bank order in the formats Fortnox documents', function () {
    Http::fake(['*/documents' => Http::response(null, 201), '*' => Http::response(['id' => 'o1'])]);

    fortnox()->bankProcessOrders()->update('o1', ['status' => 'COMPLETED']);
    fortnox()->bankProcessOrders()->saveDocument('o1', 'LiquidityCertificate', '%PDF-1.4', 'intyg.pdf', Carbon::parse('2026-03-31'));

    [$update, $document] = Http::recorded()->map(fn (array $pair) => $pair[0])->all();

    expect($update->header('Content-Type'))->toBe(['application/json-patch+json'])
        ->and($update->body())->toBe('{"status":"COMPLETED"}')
        ->and($document->method())->toBe('PUT')
        ->and($document->body())->toContain('filename="intyg.pdf"')->toContain('name="type"')->toContain('LiquidityCertificate')->toContain('2026-03-31');
});
