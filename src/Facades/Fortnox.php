<?php

namespace BernskioldMedia\Fortnox\Facades;

use BernskioldMedia\Fortnox\Resources\AbsenceTransaction;
use BernskioldMedia\Fortnox\Resources\Account;
use BernskioldMedia\Fortnox\Resources\AccountChart;
use BernskioldMedia\Fortnox\Resources\Archive;
use BernskioldMedia\Fortnox\Resources\Article;
use BernskioldMedia\Fortnox\Resources\ArticleFileConnection;
use BernskioldMedia\Fortnox\Resources\ArticleRegistration;
use BernskioldMedia\Fortnox\Resources\ArticleUrlConnection;
use BernskioldMedia\Fortnox\Resources\Asset;
use BernskioldMedia\Fortnox\Resources\AssetFileConnection;
use BernskioldMedia\Fortnox\Resources\AssetType;
use BernskioldMedia\Fortnox\Resources\AttendanceTransaction;
use BernskioldMedia\Fortnox\Resources\BankProcessOrder;
use BernskioldMedia\Fortnox\Resources\BankProcessStartOrder;
use BernskioldMedia\Fortnox\Resources\BankProcessWebhook;
use BernskioldMedia\Fortnox\Resources\CompanyInformation;
use BernskioldMedia\Fortnox\Resources\CompanySettings;
use BernskioldMedia\Fortnox\Resources\Contract;
use BernskioldMedia\Fortnox\Resources\ContractAccrual;
use BernskioldMedia\Fortnox\Resources\ContractTemplate;
use BernskioldMedia\Fortnox\Resources\CostCenter;
use BernskioldMedia\Fortnox\Resources\Currency;
use BernskioldMedia\Fortnox\Resources\CustomDocumentType;
use BernskioldMedia\Fortnox\Resources\Customer;
use BernskioldMedia\Fortnox\Resources\CustomerReference;
use BernskioldMedia\Fortnox\Resources\CustomInboundDocument;
use BernskioldMedia\Fortnox\Resources\CustomOutboundDocument;
use BernskioldMedia\Fortnox\Resources\EmailSender;
use BernskioldMedia\Fortnox\Resources\Employee;
use BernskioldMedia\Fortnox\Resources\EuVatLimitRegulation;
use BernskioldMedia\Fortnox\Resources\Expense;
use BernskioldMedia\Fortnox\Resources\FileAttachment;
use BernskioldMedia\Fortnox\Resources\FinancialYear;
use BernskioldMedia\Fortnox\Resources\Inbox;
use BernskioldMedia\Fortnox\Resources\IncomingGoods;
use BernskioldMedia\Fortnox\Resources\Integration;
use BernskioldMedia\Fortnox\Resources\Invoice;
use BernskioldMedia\Fortnox\Resources\InvoiceAccrual;
use BernskioldMedia\Fortnox\Resources\InvoicePayment;
use BernskioldMedia\Fortnox\Resources\Label;
use BernskioldMedia\Fortnox\Resources\LockedPeriod;
use BernskioldMedia\Fortnox\Resources\ManualDelivery;
use BernskioldMedia\Fortnox\Resources\ManualInboundDelivery;
use BernskioldMedia\Fortnox\Resources\ManualOutboundDelivery;
use BernskioldMedia\Fortnox\Resources\Me;
use BernskioldMedia\Fortnox\Resources\ModeOfPayment;
use BernskioldMedia\Fortnox\Resources\NoxFinansInvoice;
use BernskioldMedia\Fortnox\Resources\Offer;
use BernskioldMedia\Fortnox\Resources\Order;
use BernskioldMedia\Fortnox\Resources\PreDefinedAccount;
use BernskioldMedia\Fortnox\Resources\PreDefinedVoucherSeries;
use BernskioldMedia\Fortnox\Resources\Price;
use BernskioldMedia\Fortnox\Resources\PriceList;
use BernskioldMedia\Fortnox\Resources\PrintTemplate;
use BernskioldMedia\Fortnox\Resources\ProductionOrder;
use BernskioldMedia\Fortnox\Resources\Project;
use BernskioldMedia\Fortnox\Resources\PurchaseOrder;
use BernskioldMedia\Fortnox\Resources\Recurring;
use BernskioldMedia\Fortnox\Resources\RecurringInvoiceRequest;
use BernskioldMedia\Fortnox\Resources\SalaryTransaction;
use BernskioldMedia\Fortnox\Resources\ScheduleTime;
use BernskioldMedia\Fortnox\Resources\Sie;
use BernskioldMedia\Fortnox\Resources\StockBalance;
use BernskioldMedia\Fortnox\Resources\StockPoint;
use BernskioldMedia\Fortnox\Resources\StockTaking;
use BernskioldMedia\Fortnox\Resources\StockTransfer;
use BernskioldMedia\Fortnox\Resources\Supplier;
use BernskioldMedia\Fortnox\Resources\SupplierInvoice;
use BernskioldMedia\Fortnox\Resources\SupplierInvoiceAccrual;
use BernskioldMedia\Fortnox\Resources\SupplierInvoiceExternalUrlConnection;
use BernskioldMedia\Fortnox\Resources\SupplierInvoiceFileConnection;
use BernskioldMedia\Fortnox\Resources\SupplierInvoicePayment;
use BernskioldMedia\Fortnox\Resources\TaxReduction;
use BernskioldMedia\Fortnox\Resources\TermsOfDelivery;
use BernskioldMedia\Fortnox\Resources\TermsOfPayment;
use BernskioldMedia\Fortnox\Resources\TimeRegistration;
use BernskioldMedia\Fortnox\Resources\Unit;
use BernskioldMedia\Fortnox\Resources\VacationDebtBasis;
use BernskioldMedia\Fortnox\Resources\Voucher;
use BernskioldMedia\Fortnox\Resources\VoucherFileConnection;
use BernskioldMedia\Fortnox\Resources\VoucherSeries;
use BernskioldMedia\Fortnox\Resources\WarehouseStatus;
use BernskioldMedia\Fortnox\Resources\WayOfDelivery;
use Illuminate\Support\Facades\Facade;

/**
 * @method static AbsenceTransaction absenceTransactions()
 * @method static Account accounts()
 * @method static AccountChart accountCharts()
 * @method static Archive archive()
 * @method static Article articles()
 * @method static ArticleFileConnection articleFileConnections()
 * @method static ArticleRegistration articleRegistrations()
 * @method static ArticleUrlConnection articleUrlConnections()
 * @method static Asset assets()
 * @method static AssetFileConnection assetFileConnections()
 * @method static AssetType assetTypes()
 * @method static AttendanceTransaction attendanceTransactions()
 * @method static BankProcessOrder bankProcessOrders()
 * @method static BankProcessStartOrder bankProcessStartOrders()
 * @method static BankProcessWebhook bankProcessWebhooks()
 * @method static CompanyInformation companyInformation()
 * @method static CompanySettings companySettings()
 * @method static Contract contracts()
 * @method static ContractAccrual contractAccruals()
 * @method static ContractTemplate contractTemplates()
 * @method static CostCenter costCenters()
 * @method static Currency currencies()
 * @method static CustomDocumentType customDocumentTypes()
 * @method static Customer customers()
 * @method static CustomerReference customerReferences()
 * @method static CustomInboundDocument customInboundDocuments()
 * @method static CustomOutboundDocument customOutboundDocuments()
 * @method static EmailSender emailSenders()
 * @method static Employee employees()
 * @method static EuVatLimitRegulation euVatLimitRegulation()
 * @method static Expense expenses()
 * @method static FileAttachment fileAttachments()
 * @method static FinancialYear financialYears()
 * @method static Inbox inbox()
 * @method static IncomingGoods incomingGoods()
 * @method static Integration integrations()
 * @method static Invoice invoices()
 * @method static InvoiceAccrual invoiceAccruals()
 * @method static InvoicePayment invoicePayments()
 * @method static Label labels()
 * @method static LockedPeriod lockedPeriod()
 * @method static ManualDelivery manualDeliveries()
 * @method static ManualInboundDelivery manualInboundDeliveries()
 * @method static ManualOutboundDelivery manualOutboundDeliveries()
 * @method static Me me()
 * @method static ModeOfPayment modesOfPayments()
 * @method static NoxFinansInvoice noxFinansInvoices()
 * @method static Offer offers()
 * @method static Order orders()
 * @method static PreDefinedAccount preDefinedAccounts()
 * @method static PreDefinedVoucherSeries preDefinedVoucherSeries()
 * @method static Price prices()
 * @method static PriceList priceLists()
 * @method static PrintTemplate printTemplates()
 * @method static ProductionOrder productionOrders()
 * @method static Project project()
 * @method static Project projects()
 * @method static PurchaseOrder purchaseOrders()
 * @method static Recurring recurrings()
 * @method static RecurringInvoiceRequest recurringInvoiceRequests()
 * @method static SalaryTransaction salaryTransactions()
 * @method static ScheduleTime scheduleTimes()
 * @method static Sie sie()
 * @method static StockBalance stockBalances()
 * @method static StockPoint stockPoints()
 * @method static StockTaking stockTakings()
 * @method static StockTransfer stockTransfers()
 * @method static Supplier suppliers()
 * @method static SupplierInvoice supplierInvoices()
 * @method static SupplierInvoiceAccrual supplierInvoiceAccruals()
 * @method static SupplierInvoiceExternalUrlConnection supplierInvoiceExternalUrlConnections()
 * @method static SupplierInvoiceFileConnection supplierInvoiceFileConnections()
 * @method static SupplierInvoicePayment supplierInvoicePayments()
 * @method static TaxReduction taxReductions()
 * @method static TermsOfDelivery termsOfDeliveries()
 * @method static TermsOfPayment termsOfPayments()
 * @method static TimeRegistration timeRegistrations()
 * @method static Unit units()
 * @method static VacationDebtBasis vacationDebtBasis()
 * @method static Voucher vouchers()
 * @method static VoucherFileConnection voucherFileConnections()
 * @method static VoucherSeries voucherSeries()
 * @method static WarehouseStatus warehouseStatus()
 * @method static WayOfDelivery wayOfDeliveries()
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
