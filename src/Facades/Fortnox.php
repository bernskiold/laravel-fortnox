<?php

namespace BernskioldMedia\Fortnox\Facades;

use BernskioldMedia\Fortnox\Resources\AbsenceTransaction;
use BernskioldMedia\Fortnox\Resources\Account;
use BernskioldMedia\Fortnox\Resources\AccountChart;
use BernskioldMedia\Fortnox\Resources\Contract;
use BernskioldMedia\Fortnox\Resources\ContractAccrual;
use BernskioldMedia\Fortnox\Resources\ContractTemplate;
use BernskioldMedia\Fortnox\Resources\Customer;
use BernskioldMedia\Fortnox\Resources\CustomerReference;
use BernskioldMedia\Fortnox\Resources\FinancialYear;
use BernskioldMedia\Fortnox\Resources\Invoice;
use BernskioldMedia\Fortnox\Resources\InvoiceAccrual;
use BernskioldMedia\Fortnox\Resources\InvoicePayment;
use BernskioldMedia\Fortnox\Resources\NoxFinansInvoice;
use BernskioldMedia\Fortnox\Resources\Offer;
use BernskioldMedia\Fortnox\Resources\Order;
use BernskioldMedia\Fortnox\Resources\Project;
use BernskioldMedia\Fortnox\Resources\Sie;
use BernskioldMedia\Fortnox\Resources\Supplier;
use BernskioldMedia\Fortnox\Resources\SupplierInvoice;
use BernskioldMedia\Fortnox\Resources\SupplierInvoicePayment;
use BernskioldMedia\Fortnox\Resources\TaxReduction;
use BernskioldMedia\Fortnox\Resources\Voucher;
use Illuminate\Support\Facades\Facade;

/**
 * @method static AbsenceTransaction absenceTransactions()
 * @method static Account accounts()
 * @method static AccountChart accountCharts()
 * @method static Contract contracts()
 * @method static ContractAccrual contractAccruals()
 * @method static ContractTemplate contractTemplates()
 * @method static Customer customers()
 * @method static CustomerReference customerReferences()
 * @method static FinancialYear financialYears()
 * @method static Invoice invoices()
 * @method static InvoiceAccrual invoiceAccruals()
 * @method static InvoicePayment invoicePayments()
 * @method static NoxFinansInvoice noxFinansInvoices()
 * @method static Offer offers()
 * @method static Order orders()
 * @method static Project project()
 * @method static Sie sie()
 * @method static Supplier suppliers()
 * @method static SupplierInvoice supplierInvoices()
 * @method static SupplierInvoicePayment supplierInvoicePayments()
 * @method static TaxReduction taxReductions()
 * @method static Voucher vouchers()
 *
 * @see \BernskioldMedia\Fortnox\Fortnox
 */
class Fortnox extends Facade
{
    protected static function getFacadeAccessor()
    {
        return 'laravel-fortnox';
    }
}
