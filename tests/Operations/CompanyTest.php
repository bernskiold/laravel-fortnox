<?php

use BernskioldMedia\Fortnox\Fortnox;
use Carbon\Carbon;

it('covers every payroll and company operation', function () {
    expectOperations('company', [
        'GET /3/absencetransactions' => fn (Fortnox $fortnox) => $fortnox->absenceTransactions()->all(),
        'GET /3/absencetransactions/7' => fn (Fortnox $fortnox) => $fortnox->absenceTransactions()->get(7),
        'POST /3/absencetransactions' => fn (Fortnox $fortnox, array $data) => $fortnox->absenceTransactions()->create($data),
        'PUT /3/absencetransactions/7' => fn (Fortnox $fortnox, array $data) => $fortnox->absenceTransactions()->update(7, $data),
        'DELETE /3/absencetransactions/7' => fn (Fortnox $fortnox) => $fortnox->absenceTransactions()->delete(7),
        'GET /3/absencetransactions?employeeid=7&date=2026-03-31' => fn (Fortnox $fortnox) => $fortnox->absenceTransactions()->employee(7)->date(Carbon::parse('2026-03-31'))->all(),
        'GET /3/absencetransactions/7/2026-03-31/SJK' => fn (Fortnox $fortnox) => $fortnox->absenceTransactions()->getFor(7, Carbon::parse('2026-03-31'), 'SJK'),
        'GET /3/attendancetransactions' => fn (Fortnox $fortnox) => $fortnox->attendanceTransactions()->all(),
        'GET /3/attendancetransactions/7' => fn (Fortnox $fortnox) => $fortnox->attendanceTransactions()->get(7),
        'POST /3/attendancetransactions' => fn (Fortnox $fortnox, array $data) => $fortnox->attendanceTransactions()->create($data),
        'PUT /3/attendancetransactions/7' => fn (Fortnox $fortnox, array $data) => $fortnox->attendanceTransactions()->update(7, $data),
        'DELETE /3/attendancetransactions/7' => fn (Fortnox $fortnox) => $fortnox->attendanceTransactions()->delete(7),
        'GET /3/attendancetransactions?employeeid=7&date=2026-03-31' => fn (Fortnox $fortnox) => $fortnox->attendanceTransactions()->employee(7)->date(Carbon::parse('2026-03-31'))->all(),
        'GET /3/attendancetransactions/7/2026-03-31/SJK' => fn (Fortnox $fortnox) => $fortnox->attendanceTransactions()->getFor(7, Carbon::parse('2026-03-31'), 'SJK'),
        'GET /3/employees' => fn (Fortnox $fortnox) => $fortnox->employees()->all(),
        'GET /3/employees/7' => fn (Fortnox $fortnox) => $fortnox->employees()->get(7),
        'POST /3/employees' => fn (Fortnox $fortnox, array $data) => $fortnox->employees()->create($data),
        'PUT /3/employees/7' => fn (Fortnox $fortnox, array $data) => $fortnox->employees()->update(7, $data),
        'GET /3/expenses' => fn (Fortnox $fortnox) => $fortnox->expenses()->all(),
        'GET /3/expenses/7' => fn (Fortnox $fortnox) => $fortnox->expenses()->get(7),
        'POST /3/expenses' => fn (Fortnox $fortnox, array $data) => $fortnox->expenses()->create($data),
        'GET /3/salarytransactions' => fn (Fortnox $fortnox) => $fortnox->salaryTransactions()->all(),
        'GET /3/salarytransactions/7' => fn (Fortnox $fortnox) => $fortnox->salaryTransactions()->get(7),
        'POST /3/salarytransactions' => fn (Fortnox $fortnox, array $data) => $fortnox->salaryTransactions()->create($data),
        'PUT /3/salarytransactions/7' => fn (Fortnox $fortnox, array $data) => $fortnox->salaryTransactions()->update(7, $data),
        'DELETE /3/salarytransactions/7' => fn (Fortnox $fortnox) => $fortnox->salaryTransactions()->delete(7),
        'GET /3/salarytransactions?employeeId=7&date=2026-03-31' => fn (Fortnox $fortnox) => $fortnox->salaryTransactions()->employee(7)->date(Carbon::parse('2026-03-31'))->all(),
        'GET /3/scheduletimes/7/2026-03-31' => fn (Fortnox $fortnox) => $fortnox->scheduleTimes()->get(7, Carbon::parse('2026-03-31')),
        'PUT /3/scheduletimes/7/2026-03-31' => fn (Fortnox $fortnox, array $data) => $fortnox->scheduleTimes()->update(7, Carbon::parse('2026-03-31'), $data),
        'PUT /3/scheduletimes/7/2026-03-31/resetday' => fn (Fortnox $fortnox) => $fortnox->scheduleTimes()->reset(7, Carbon::parse('2026-03-31')),
        'GET /3/vacationdebtbasis/2026/3' => fn (Fortnox $fortnox) => $fortnox->vacationDebtBasis()->get(2026, 3),
        'GET /3/companyinformation' => fn (Fortnox $fortnox) => $fortnox->companyInformation()->get(),
        'GET /3/settings/company' => fn (Fortnox $fortnox) => $fortnox->companySettings()->get(),
        'GET /3/settings/lockedperiod' => fn (Fortnox $fortnox) => $fortnox->lockedPeriod()->get(),
        'GET /3/me' => fn (Fortnox $fortnox) => $fortnox->me()->get(),
        'GET /3/euvatlimitregulation' => fn (Fortnox $fortnox) => $fortnox->euVatLimitRegulation()->get(),
        'GET /3/euvatlimitregulation?year=2026' => fn (Fortnox $fortnox) => $fortnox->euVatLimitRegulation()->get(2026),
        'GET /3/emailsenders' => fn (Fortnox $fortnox) => $fortnox->emailSenders()->all(),
        'POST /3/emailsenders/trusted' => fn (Fortnox $fortnox) => $fortnox->emailSenders()->trust('a@example.com'),
        'DELETE /3/emailsenders/trusted/7' => fn (Fortnox $fortnox) => $fortnox->emailSenders()->deleteTrusted(7),
    ]);
});
