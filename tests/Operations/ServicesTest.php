<?php

use BernskioldMedia\Fortnox\Fortnox;
use Carbon\Carbon;

it('covers every recurring billing, time, bank and developer operation', function () {
    expectOperations('services', [
        'GET /api/recurring-billing/recurrings-v1?statuses=ACTIVE%2CDRAFT&sortby=SERIAL_NUMBER&order=DESC' => fn (Fortnox $fortnox) => $fortnox->recurrings()->search('statuses', ['ACTIVE', 'DRAFT'])->sortByDesc('SERIAL_NUMBER')->all(),
        'POST /api/recurring-billing/recurrings-v1' => fn (Fortnox $fortnox, array $data) => $fortnox->recurrings()->create($data),
        'GET /api/recurring-billing/recurrings-v1/r1' => fn (Fortnox $fortnox) => $fortnox->recurrings()->get('r1'),
        'PUT /api/recurring-billing/recurrings-v1/r1' => fn (Fortnox $fortnox, array $data) => $fortnox->recurrings()->update('r1', $data, '"v1"'),
        'PATCH /api/recurring-billing/recurrings-v1/r1' => fn (Fortnox $fortnox, array $data) => $fortnox->recurrings()->patch('r1', $data, '"v1"'),
        'GET /api/recurring-billing/recurrings-v1/r1/deviations' => fn (Fortnox $fortnox) => $fortnox->recurrings()->deviations('r1'),
        'GET /api/recurring-billing/recurrings-v1/r1/deviations/d1' => fn (Fortnox $fortnox) => $fortnox->recurrings()->deviation('r1', 'd1'),
        'GET /api/recurring-billing/recurrings-v1/r1/labels' => fn (Fortnox $fortnox) => $fortnox->recurrings()->labels('r1'),
        'GET /api/recurring-billing/recurrings-invoice-requests-v1?recurring-ids=r1%2Cr2&status=PENDING' => fn (Fortnox $fortnox) => $fortnox->recurringInvoiceRequests()->for(['r1', 'r2'], ['PENDING']),
        'POST /api/recurring-billing/recurrings-invoice-requests-v1?processing-mode=SYNC' => fn (Fortnox $fortnox) => $fortnox->recurringInvoiceRequests()->create(['r1']),
        'POST /api/recurring-billing/recurrings-invoice-requests-v1?processing-mode=ASYNC' => fn (Fortnox $fortnox) => $fortnox->recurringInvoiceRequests()->create(['r1'], async: true),
        'GET /api/recurring-billing/recurrings-invoice-requests-v1/i1' => fn (Fortnox $fortnox) => $fortnox->recurringInvoiceRequests()->get('i1'),
        'GET /api/time/registrations-v2?fromDate=2026-03-31&toDate=2026-03-31&customerIds=1&customerIds=2&invoiced=false' => fn (Fortnox $fortnox) => $fortnox->timeRegistrations()->from(Carbon::parse('2026-03-31'))->to(Carbon::parse('2026-03-31'))->search('customerIds', [1, 2])->search('invoiced', false)->all(),
        'GET /api/time/articles-v1?fromDate=2026-03-31' => fn (Fortnox $fortnox) => $fortnox->articleRegistrations()->from(Carbon::parse('2026-03-31'))->all(),
        'GET /api/bank-process-orders/v1?limit=10&offset=20' => fn (Fortnox $fortnox) => $fortnox->bankProcessOrders()->perPage(10)->offset(20)->all(),
        'GET /api/bank-process-orders/v1/o1' => fn (Fortnox $fortnox) => $fortnox->bankProcessOrders()->get('o1'),
        'PATCH /api/bank-process-orders/v1/o1' => fn (Fortnox $fortnox, array $data) => $fortnox->bankProcessOrders()->update('o1', $data),
        'GET /api/bank-process-orders/v1/o1/documents' => fn (Fortnox $fortnox) => $fortnox->bankProcessOrders()->documents('o1'),
        'POST /api/bank-process-orders/v1/o1/documents' => fn (Fortnox $fortnox) => $fortnox->bankProcessOrders()->createDocument('o1', 'Certificate', '%PDF', 'a.pdf'),
        'GET /api/bank-process-orders/v1/o1/documents/Certificate/content' => fn (Fortnox $fortnox) => $fortnox->bankProcessOrders()->downloadDocument('o1', 'Certificate'),
        'GET /api/bank-process-start-orders/v1?limit=10&offset=20' => fn (Fortnox $fortnox) => $fortnox->bankProcessStartOrders()->perPage(10)->offset(20)->all(),
        'GET /api/bank-process-start-orders/v1/o1' => fn (Fortnox $fortnox) => $fortnox->bankProcessStartOrders()->get('o1'),
        'PATCH /api/bank-process-start-orders/v1/o1' => fn (Fortnox $fortnox, array $data) => $fortnox->bankProcessStartOrders()->update('o1', $data),
        'GET /api/bank-process-start-orders/v1/o1/documents' => fn (Fortnox $fortnox) => $fortnox->bankProcessStartOrders()->documents('o1'),
        'POST /api/bank-process-start-orders/v1/o1/documents' => fn (Fortnox $fortnox) => $fortnox->bankProcessStartOrders()->createDocument('o1', 'Certificate', '%PDF', 'a.pdf'),
        'GET /api/bank-process-start-orders/v1/o1/documents/Certificate/content' => fn (Fortnox $fortnox) => $fortnox->bankProcessStartOrders()->downloadDocument('o1', 'Certificate'),
        'PUT /api/bank-process-orders/v1/o1/documents' => fn (Fortnox $fortnox) => $fortnox->bankProcessOrders()->saveDocument('o1', 'Certificate', '%PDF', 'a.pdf', Carbon::parse('2026-03-31')),
        'GET /api/bank-process-orders/v1/find-by-organization-number/556677-8899' => fn (Fortnox $fortnox) => $fortnox->bankProcessOrders()->findByOrganizationNumber('556677-8899'),
        'GET /api/bank-process-webhooks/v1' => fn (Fortnox $fortnox) => $fortnox->bankProcessWebhooks()->all(),
        'POST /api/bank-process-webhooks/v1' => fn (Fortnox $fortnox, array $data) => $fortnox->bankProcessWebhooks()->create($data),
        'GET /api/bank-process-webhooks/v1/w1' => fn (Fortnox $fortnox) => $fortnox->bankProcessWebhooks()->get('w1'),
        'PATCH /api/bank-process-webhooks/v1/w1' => fn (Fortnox $fortnox, array $data) => $fortnox->bankProcessWebhooks()->update('w1', $data),
        'DELETE /api/bank-process-webhooks/v1/w1' => fn (Fortnox $fortnox) => $fortnox->bankProcessWebhooks()->delete('w1'),
        'POST /api/bank-process-webhooks/v1/w1/evaluate' => fn (Fortnox $fortnox) => $fortnox->bankProcessWebhooks()->evaluate('w1'),
        'GET /api/integration-developer/ratings-v1' => fn (Fortnox $fortnox) => $fortnox->integrations()->ratings(),
        'GET /api/integration-developer/ratings-v1?integrationId=a1&includeOnlyUnrespondedRatings=true' => fn (Fortnox $fortnox) => $fortnox->integrations()->ratings('a1', onlyUnanswered: true),
        'GET /api/integration-developer/sales-v1/a1' => fn (Fortnox $fortnox) => $fortnox->integrations()->sales('a1'),
        'GET /api/integration-developer/users/users-v1/a1/29302' => fn (Fortnox $fortnox) => $fortnox->integrations()->users('a1', 29302),
    ]);
});
