<?php

namespace BernskioldMedia\Fortnox;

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

class Fortnox
{
    public function __construct(
        protected FortnoxClient $client
    ) {
    }

    public function absenceTransactions(): AbsenceTransaction
    {
        return new AbsenceTransaction($this->client);
    }

    public function accounts(): Account
    {
        return new Account($this->client);
    }

    public function accountCharts(): AccountChart
    {
        return new AccountChart($this->client);
    }

    public function archive(): Archive
    {
        return new Archive($this->client);
    }

    public function articles(): Article
    {
        return new Article($this->client);
    }

    public function articleFileConnections(): ArticleFileConnection
    {
        return new ArticleFileConnection($this->client);
    }

    public function articleRegistrations(): ArticleRegistration
    {
        return new ArticleRegistration($this->client);
    }

    public function articleUrlConnections(): ArticleUrlConnection
    {
        return new ArticleUrlConnection($this->client);
    }

    public function assets(): Asset
    {
        return new Asset($this->client);
    }

    public function assetFileConnections(): AssetFileConnection
    {
        return new AssetFileConnection($this->client);
    }

    public function assetTypes(): AssetType
    {
        return new AssetType($this->client);
    }

    public function attendanceTransactions(): AttendanceTransaction
    {
        return new AttendanceTransaction($this->client);
    }

    public function bankProcessOrders(): BankProcessOrder
    {
        return new BankProcessOrder($this->client);
    }

    public function bankProcessStartOrders(): BankProcessStartOrder
    {
        return new BankProcessStartOrder($this->client);
    }

    public function bankProcessWebhooks(): BankProcessWebhook
    {
        return new BankProcessWebhook($this->client);
    }

    public function companyInformation(): CompanyInformation
    {
        return new CompanyInformation($this->client);
    }

    public function companySettings(): CompanySettings
    {
        return new CompanySettings($this->client);
    }

    public function contracts(): Contract
    {
        return new Contract($this->client);
    }

    public function contractAccruals(): ContractAccrual
    {
        return new ContractAccrual($this->client);
    }

    public function contractTemplates(): ContractTemplate
    {
        return new ContractTemplate($this->client);
    }

    public function costCenters(): CostCenter
    {
        return new CostCenter($this->client);
    }

    public function currencies(): Currency
    {
        return new Currency($this->client);
    }

    public function customDocumentTypes(): CustomDocumentType
    {
        return new CustomDocumentType($this->client);
    }

    public function customers(): Customer
    {
        return new Customer($this->client);
    }

    public function customerReferences(): CustomerReference
    {
        return new CustomerReference($this->client);
    }

    public function customInboundDocuments(): CustomInboundDocument
    {
        return new CustomInboundDocument($this->client);
    }

    public function customOutboundDocuments(): CustomOutboundDocument
    {
        return new CustomOutboundDocument($this->client);
    }

    public function emailSenders(): EmailSender
    {
        return new EmailSender($this->client);
    }

    public function employees(): Employee
    {
        return new Employee($this->client);
    }

    public function euVatLimitRegulation(): EuVatLimitRegulation
    {
        return new EuVatLimitRegulation($this->client);
    }

    public function expenses(): Expense
    {
        return new Expense($this->client);
    }

    public function fileAttachments(): FileAttachment
    {
        return new FileAttachment($this->client);
    }

    public function financialYears(): FinancialYear
    {
        return new FinancialYear($this->client);
    }

    public function inbox(): Inbox
    {
        return new Inbox($this->client);
    }

    public function incomingGoods(): IncomingGoods
    {
        return new IncomingGoods($this->client);
    }

    public function integrations(): Integration
    {
        return new Integration($this->client);
    }

    public function invoices(): Invoice
    {
        return new Invoice($this->client);
    }

    public function invoiceAccruals(): InvoiceAccrual
    {
        return new InvoiceAccrual($this->client);
    }

    public function invoicePayments(): InvoicePayment
    {
        return new InvoicePayment($this->client);
    }

    public function labels(): Label
    {
        return new Label($this->client);
    }

    public function lockedPeriod(): LockedPeriod
    {
        return new LockedPeriod($this->client);
    }

    public function manualDeliveries(): ManualDelivery
    {
        return new ManualDelivery($this->client);
    }

    public function manualInboundDeliveries(): ManualInboundDelivery
    {
        return new ManualInboundDelivery($this->client);
    }

    public function manualOutboundDeliveries(): ManualOutboundDelivery
    {
        return new ManualOutboundDelivery($this->client);
    }

    public function me(): Me
    {
        return new Me($this->client);
    }

    public function modesOfPayments(): ModeOfPayment
    {
        return new ModeOfPayment($this->client);
    }

    public function noxFinansInvoices(): NoxFinansInvoice
    {
        return new NoxFinansInvoice($this->client);
    }

    public function offers(): Offer
    {
        return new Offer($this->client);
    }

    public function orders(): Order
    {
        return new Order($this->client);
    }

    public function preDefinedAccounts(): PreDefinedAccount
    {
        return new PreDefinedAccount($this->client);
    }

    public function preDefinedVoucherSeries(): PreDefinedVoucherSeries
    {
        return new PreDefinedVoucherSeries($this->client);
    }

    public function prices(): Price
    {
        return new Price($this->client);
    }

    public function priceLists(): PriceList
    {
        return new PriceList($this->client);
    }

    public function printTemplates(): PrintTemplate
    {
        return new PrintTemplate($this->client);
    }

    public function productionOrders(): ProductionOrder
    {
        return new ProductionOrder($this->client);
    }

    public function project(): Project
    {
        return new Project($this->client);
    }

    public function projects(): Project
    {
        return new Project($this->client);
    }

    public function purchaseOrders(): PurchaseOrder
    {
        return new PurchaseOrder($this->client);
    }

    public function recurrings(): Recurring
    {
        return new Recurring($this->client);
    }

    public function recurringInvoiceRequests(): RecurringInvoiceRequest
    {
        return new RecurringInvoiceRequest($this->client);
    }

    public function salaryTransactions(): SalaryTransaction
    {
        return new SalaryTransaction($this->client);
    }

    public function scheduleTimes(): ScheduleTime
    {
        return new ScheduleTime($this->client);
    }

    public function sie(): Sie
    {
        return new Sie($this->client);
    }

    public function stockBalances(): StockBalance
    {
        return new StockBalance($this->client);
    }

    public function stockPoints(): StockPoint
    {
        return new StockPoint($this->client);
    }

    public function stockTakings(): StockTaking
    {
        return new StockTaking($this->client);
    }

    public function stockTransfers(): StockTransfer
    {
        return new StockTransfer($this->client);
    }

    public function suppliers(): Supplier
    {
        return new Supplier($this->client);
    }

    public function supplierInvoices(): SupplierInvoice
    {
        return new SupplierInvoice($this->client);
    }

    public function supplierInvoiceAccruals(): SupplierInvoiceAccrual
    {
        return new SupplierInvoiceAccrual($this->client);
    }

    public function supplierInvoiceExternalUrlConnections(): SupplierInvoiceExternalUrlConnection
    {
        return new SupplierInvoiceExternalUrlConnection($this->client);
    }

    public function supplierInvoiceFileConnections(): SupplierInvoiceFileConnection
    {
        return new SupplierInvoiceFileConnection($this->client);
    }

    public function supplierInvoicePayments(): SupplierInvoicePayment
    {
        return new SupplierInvoicePayment($this->client);
    }

    public function taxReductions(): TaxReduction
    {
        return new TaxReduction($this->client);
    }

    public function termsOfDeliveries(): TermsOfDelivery
    {
        return new TermsOfDelivery($this->client);
    }

    public function termsOfPayments(): TermsOfPayment
    {
        return new TermsOfPayment($this->client);
    }

    public function timeRegistrations(): TimeRegistration
    {
        return new TimeRegistration($this->client);
    }

    public function units(): Unit
    {
        return new Unit($this->client);
    }

    public function vacationDebtBasis(): VacationDebtBasis
    {
        return new VacationDebtBasis($this->client);
    }

    public function vouchers(): Voucher
    {
        return new Voucher($this->client);
    }

    public function voucherFileConnections(): VoucherFileConnection
    {
        return new VoucherFileConnection($this->client);
    }

    public function voucherSeries(): VoucherSeries
    {
        return new VoucherSeries($this->client);
    }

    public function warehouseStatus(): WarehouseStatus
    {
        return new WarehouseStatus($this->client);
    }

    public function wayOfDeliveries(): WayOfDelivery
    {
        return new WayOfDelivery($this->client);
    }
}
