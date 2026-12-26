<?php

namespace BernskioldMedia\Fortnox;

use BernskioldMedia\Fortnox\Resources\AbsenceTransaction;
use BernskioldMedia\Fortnox\Resources\Account;
use BernskioldMedia\Fortnox\Resources\AccountChart;
use BernskioldMedia\Fortnox\Resources\Article;
use BernskioldMedia\Fortnox\Resources\ArticleFileConnection;
use BernskioldMedia\Fortnox\Resources\ArticleUrlConnection;
use BernskioldMedia\Fortnox\Resources\Contract;
use BernskioldMedia\Fortnox\Resources\ContractAccrual;
use BernskioldMedia\Fortnox\Resources\ContractTemplate;
use BernskioldMedia\Fortnox\Resources\CostCenter;
use BernskioldMedia\Fortnox\Resources\Currency;
use BernskioldMedia\Fortnox\Resources\Customer;
use BernskioldMedia\Fortnox\Resources\CustomerReference;
use BernskioldMedia\Fortnox\Resources\FinancialYear;
use BernskioldMedia\Fortnox\Resources\Invoice;
use BernskioldMedia\Fortnox\Resources\InvoiceAccrual;
use BernskioldMedia\Fortnox\Resources\InvoicePayment;
use BernskioldMedia\Fortnox\Resources\Label;
use BernskioldMedia\Fortnox\Resources\ModeOfPayment;
use BernskioldMedia\Fortnox\Resources\NoxFinansInvoice;
use BernskioldMedia\Fortnox\Resources\Offer;
use BernskioldMedia\Fortnox\Resources\Order;
use BernskioldMedia\Fortnox\Resources\Price;
use BernskioldMedia\Fortnox\Resources\PriceList;
use BernskioldMedia\Fortnox\Resources\PrintTemplate;
use BernskioldMedia\Fortnox\Resources\Project;
use BernskioldMedia\Fortnox\Resources\Sie;
use BernskioldMedia\Fortnox\Resources\Supplier;
use BernskioldMedia\Fortnox\Resources\SupplierInvoice;
use BernskioldMedia\Fortnox\Resources\SupplierInvoicePayment;
use BernskioldMedia\Fortnox\Resources\TaxReduction;
use BernskioldMedia\Fortnox\Resources\TermsOfDelivery;
use BernskioldMedia\Fortnox\Resources\TermsOfPayment;
use BernskioldMedia\Fortnox\Resources\Unit;
use BernskioldMedia\Fortnox\Resources\Voucher;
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

    public function articles(): Article
    {
        return new Article($this->client);
    }

    public function articleFileConnections(): ArticleFileConnection
    {
        return new ArticleFileConnection($this->client);
    }

    public function articleUrlConnections(): ArticleUrlConnection
    {
        return new ArticleUrlConnection($this->client);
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

    public function customers(): Customer
    {
        return new Customer($this->client);
    }

    public function customerReferences(): CustomerReference
    {
        return new CustomerReference($this->client);
    }

    public function financialYears(): FinancialYear
    {
        return new FinancialYear($this->client);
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

    public function project(): Project
    {
        return new Project($this->client);
    }

    public function projects(): Project
    {
        return new Project($this->client);
    }

    public function sie(): Sie
    {
        return new Sie($this->client);
    }

    public function suppliers(): Supplier
    {
        return new Supplier($this->client);
    }

    public function supplierInvoices(): SupplierInvoice
    {
        return new SupplierInvoice($this->client);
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

    public function units(): Unit
    {
        return new Unit($this->client);
    }

    public function vouchers(): Voucher
    {
        return new Voucher($this->client);
    }

    public function wayOfDeliveries(): WayOfDelivery
    {
        return new WayOfDelivery($this->client);
    }
}
