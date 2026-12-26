<?php

namespace BernskioldMedia\Fortnox\Enums;

/**
 * The topics Fortnox announces changes in. Each one needs its scope.
 *
 * @see https://www.fortnox.se/developer/guides-and-good-to-know/websockets
 */
enum EventTopic: string
{
    case Articles = 'articles';
    case BureauActivities = 'bureau-activities';
    case BureauAssignments = 'bureau-assignments';
    case CostCenters = 'cost-centers';
    case Currencies = 'currencies';
    case Customers = 'customers';
    case FinancialYears = 'financial-years';
    case Invoices = 'invoices';
    case Messages = 'messages';
    case Offers = 'offers';
    case Orders = 'orders';
    case Projects = 'projects';
    case Suppliers = 'suppliers';
    case SupplierInvoices = 'supplier-invoices';
    case TermsOfDeliveries = 'termsofdeliveries';
    case TermsOfPayments = 'termsofpayments';
    case Vouchers = 'vouchers';
    case WarehouseStockBalances = 'warehouse-stockbalances';
    case WaysOfDeliveries = 'waysofdeliveries';
}
