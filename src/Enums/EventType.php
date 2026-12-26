<?php

namespace BernskioldMedia\Fortnox\Enums;

/**
 * The changes Fortnox announces, without the version Fortnox adds to each type.
 *
 * @see https://www.fortnox.se/developer/guides-and-good-to-know/websockets
 */
enum EventType: string
{
    case ArticleCreated = 'article-created';
    case ArticleUpdated = 'article-updated';
    case ArticleDeleted = 'article-deleted';

    case ActivityCreated = 'activity-created';
    case ActivityUpdated = 'activity-updated';

    case AssignmentCreated = 'assignment-created';
    case AssignmentUpdated = 'assignment-updated';
    case AssignmentDeleted = 'assignment-deleted';

    case CostCenterCreated = 'cost-center-created';
    case CostCenterUpdated = 'cost-center-updated';
    case CostCenterDeleted = 'cost-center-deleted';

    case CurrencyCreated = 'currency-created';
    case CurrencyUpdated = 'currency-updated';
    case CurrencyDeleted = 'currency-deleted';

    case CustomerCreated = 'customer-created';
    case CustomerUpdated = 'customer-updated';
    case CustomerDeleted = 'customer-deleted';

    case FinancialYearCreated = 'financial-year-created';
    case FinancialYearUpdated = 'financial-year-updated';
    case FinancialYearDeleted = 'financial-year-deleted';
    case AccountCreated = 'account-created';
    case AccountUpdated = 'account-updated';
    case AccountDeleted = 'account-deleted';

    case InvoiceCreated = 'invoice-created';
    case InvoiceUpdated = 'invoice-updated';
    case InvoiceCancelled = 'invoice-cancelled';
    case InvoiceBookkeep = 'invoice-bookkeep';
    case InvoicePaymentBookkeep = 'invoicepayment-bookkeep';
    case InvoicePaymentDeleted = 'invoicepayment-deleted';
    case ReminderSent = 'reminder-sent';

    case SendPushNotificationQueued = 'send-push-notification-queued';

    case OfferCreated = 'offer-created';
    case OfferUpdated = 'offer-updated';
    case OfferCanceled = 'offer-canceled';

    case OrderCreated = 'order-created';
    case OrderUpdated = 'order-updated';
    case OrderCancelled = 'order-cancelled';

    case ProjectCreated = 'project-created';
    case ProjectUpdated = 'project-updated';
    case ProjectDeleted = 'project-deleted';

    case SupplierCreated = 'supplier-created';
    case SupplierUpdated = 'supplier-updated';
    case SupplierDeleted = 'supplier-deleted';

    case SupplierInvoiceCreated = 'supplier-invoice-created';
    case SupplierInvoiceUpdated = 'supplier-invoice-updated';
    case SupplierInvoiceCancelled = 'supplier-invoice-cancelled';
    case SupplierInvoiceBookkeep = 'supplier-invoice-bookkeep';

    case TermOfDeliveryCreated = 'termofdelivery-created';
    case TermOfDeliveryUpdated = 'termofdelivery-updated';
    case TermOfDeliveryDeleted = 'termofdelivery-deleted';

    case TermsOfPaymentsCreated = 'termsofpayments-created';
    case TermsOfPaymentsUpdated = 'termsofpayments-updated';
    case TermsOfPaymentsDeleted = 'termsofpayments-deleted';

    case VoucherCreated = 'voucher-created';
    case VoucherUpdated = 'voucher-updated';
    case VoucherDeleted = 'voucher-deleted';

    case WarehouseStockBalanceChanged = 'warehouse-stockbalance-changed';

    case WaysOfDeliveriesCreated = 'waysofdeliveries-created';
    case WaysOfDeliveriesUpdated = 'waysofdeliveries-updated';
    case WaysOfDeliveriesDeleted = 'waysofdeliveries-deleted';
}
