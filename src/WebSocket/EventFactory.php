<?php

namespace BernskioldMedia\Fortnox\WebSocket;

use BernskioldMedia\Fortnox\Events\AccountCreated;
use BernskioldMedia\Fortnox\Events\AccountDeleted;
use BernskioldMedia\Fortnox\Events\AccountUpdated;
use BernskioldMedia\Fortnox\Events\ArticleCreated;
use BernskioldMedia\Fortnox\Events\ArticleDeleted;
use BernskioldMedia\Fortnox\Events\ArticleUpdated;
use BernskioldMedia\Fortnox\Events\BureauActivityCreated;
use BernskioldMedia\Fortnox\Events\BureauActivityUpdated;
use BernskioldMedia\Fortnox\Events\BureauAssignmentCreated;
use BernskioldMedia\Fortnox\Events\BureauAssignmentDeleted;
use BernskioldMedia\Fortnox\Events\BureauAssignmentUpdated;
use BernskioldMedia\Fortnox\Events\CostCenterCreated;
use BernskioldMedia\Fortnox\Events\CostCenterDeleted;
use BernskioldMedia\Fortnox\Events\CostCenterUpdated;
use BernskioldMedia\Fortnox\Events\CurrencyCreated;
use BernskioldMedia\Fortnox\Events\CurrencyDeleted;
use BernskioldMedia\Fortnox\Events\CurrencyUpdated;
use BernskioldMedia\Fortnox\Events\CustomerCreated;
use BernskioldMedia\Fortnox\Events\CustomerDeleted;
use BernskioldMedia\Fortnox\Events\CustomerUpdated;
use BernskioldMedia\Fortnox\Events\FinancialYearCreated;
use BernskioldMedia\Fortnox\Events\FinancialYearDeleted;
use BernskioldMedia\Fortnox\Events\FinancialYearUpdated;
use BernskioldMedia\Fortnox\Events\FortnoxEvent;
use BernskioldMedia\Fortnox\Events\InvoiceBookkept;
use BernskioldMedia\Fortnox\Events\InvoiceCancelled;
use BernskioldMedia\Fortnox\Events\InvoiceCreated;
use BernskioldMedia\Fortnox\Events\InvoicePaymentBookkept;
use BernskioldMedia\Fortnox\Events\InvoicePaymentDeleted;
use BernskioldMedia\Fortnox\Events\InvoiceUpdated;
use BernskioldMedia\Fortnox\Events\OfferCancelled;
use BernskioldMedia\Fortnox\Events\OfferCreated;
use BernskioldMedia\Fortnox\Events\OfferUpdated;
use BernskioldMedia\Fortnox\Events\OrderCancelled;
use BernskioldMedia\Fortnox\Events\OrderCreated;
use BernskioldMedia\Fortnox\Events\OrderUpdated;
use BernskioldMedia\Fortnox\Events\ProjectCreated;
use BernskioldMedia\Fortnox\Events\ProjectDeleted;
use BernskioldMedia\Fortnox\Events\ProjectUpdated;
use BernskioldMedia\Fortnox\Events\PushNotificationQueued;
use BernskioldMedia\Fortnox\Events\ReminderSent;
use BernskioldMedia\Fortnox\Events\SupplierCreated;
use BernskioldMedia\Fortnox\Events\SupplierDeleted;
use BernskioldMedia\Fortnox\Events\SupplierInvoiceBookkept;
use BernskioldMedia\Fortnox\Events\SupplierInvoiceCancelled;
use BernskioldMedia\Fortnox\Events\SupplierInvoiceCreated;
use BernskioldMedia\Fortnox\Events\SupplierInvoiceUpdated;
use BernskioldMedia\Fortnox\Events\SupplierUpdated;
use BernskioldMedia\Fortnox\Events\TermOfDeliveryCreated;
use BernskioldMedia\Fortnox\Events\TermOfDeliveryDeleted;
use BernskioldMedia\Fortnox\Events\TermOfDeliveryUpdated;
use BernskioldMedia\Fortnox\Events\TermOfPaymentCreated;
use BernskioldMedia\Fortnox\Events\TermOfPaymentDeleted;
use BernskioldMedia\Fortnox\Events\TermOfPaymentUpdated;
use BernskioldMedia\Fortnox\Events\UnknownEvent;
use BernskioldMedia\Fortnox\Events\VoucherCreated;
use BernskioldMedia\Fortnox\Events\VoucherDeleted;
use BernskioldMedia\Fortnox\Events\VoucherUpdated;
use BernskioldMedia\Fortnox\Events\WarehouseStockBalanceChanged;
use BernskioldMedia\Fortnox\Events\WayOfDeliveryCreated;
use BernskioldMedia\Fortnox\Events\WayOfDeliveryDeleted;
use BernskioldMedia\Fortnox\Events\WayOfDeliveryUpdated;

/**
 * Turns a message from Fortnox into the event for its type.
 *
 * @see https://www.fortnox.se/developer/guides-and-good-to-know/websockets
 */
class EventFactory
{
    /** The events by Fortnox's type, without the version it ends with. */
    public const EVENTS = [
        'article-created' => ArticleCreated::class,
        'article-updated' => ArticleUpdated::class,
        'article-deleted' => ArticleDeleted::class,
        'activity-created' => BureauActivityCreated::class,
        'activity-updated' => BureauActivityUpdated::class,
        'assignment-created' => BureauAssignmentCreated::class,
        'assignment-updated' => BureauAssignmentUpdated::class,
        'assignment-deleted' => BureauAssignmentDeleted::class,
        'cost-center-created' => CostCenterCreated::class,
        'cost-center-updated' => CostCenterUpdated::class,
        'cost-center-deleted' => CostCenterDeleted::class,
        'currency-created' => CurrencyCreated::class,
        'currency-updated' => CurrencyUpdated::class,
        'currency-deleted' => CurrencyDeleted::class,
        'customer-created' => CustomerCreated::class,
        'customer-updated' => CustomerUpdated::class,
        'customer-deleted' => CustomerDeleted::class,
        'financial-year-created' => FinancialYearCreated::class,
        'financial-year-updated' => FinancialYearUpdated::class,
        'financial-year-deleted' => FinancialYearDeleted::class,
        'account-created' => AccountCreated::class,
        'account-updated' => AccountUpdated::class,
        'account-deleted' => AccountDeleted::class,
        'invoice-created' => InvoiceCreated::class,
        'invoice-updated' => InvoiceUpdated::class,
        'invoice-cancelled' => InvoiceCancelled::class,
        'invoice-bookkeep' => InvoiceBookkept::class,
        'invoicepayment-bookkeep' => InvoicePaymentBookkept::class,
        'invoicepayment-deleted' => InvoicePaymentDeleted::class,
        'reminder-sent' => ReminderSent::class,
        'send-push-notification-queued' => PushNotificationQueued::class,
        'offer-created' => OfferCreated::class,
        'offer-updated' => OfferUpdated::class,
        'offer-canceled' => OfferCancelled::class,
        'order-created' => OrderCreated::class,
        'order-updated' => OrderUpdated::class,
        'order-cancelled' => OrderCancelled::class,
        'project-created' => ProjectCreated::class,
        'project-updated' => ProjectUpdated::class,
        'project-deleted' => ProjectDeleted::class,
        'supplier-created' => SupplierCreated::class,
        'supplier-updated' => SupplierUpdated::class,
        'supplier-deleted' => SupplierDeleted::class,
        'supplier-invoice-created' => SupplierInvoiceCreated::class,
        'supplier-invoice-updated' => SupplierInvoiceUpdated::class,
        'supplier-invoice-cancelled' => SupplierInvoiceCancelled::class,
        'supplier-invoice-bookkeep' => SupplierInvoiceBookkept::class,
        'termofdelivery-created' => TermOfDeliveryCreated::class,
        'termofdelivery-updated' => TermOfDeliveryUpdated::class,
        'termofdelivery-deleted' => TermOfDeliveryDeleted::class,
        'termsofpayments-created' => TermOfPaymentCreated::class,
        'termsofpayments-updated' => TermOfPaymentUpdated::class,
        'termsofpayments-deleted' => TermOfPaymentDeleted::class,
        'voucher-created' => VoucherCreated::class,
        'voucher-updated' => VoucherUpdated::class,
        'voucher-deleted' => VoucherDeleted::class,
        'warehouse-stockbalance-changed' => WarehouseStockBalanceChanged::class,
        'waysofdeliveries-created' => WayOfDeliveryCreated::class,
        'waysofdeliveries-updated' => WayOfDeliveryUpdated::class,
        'waysofdeliveries-deleted' => WayOfDeliveryDeleted::class,
    ];

    /**
     * @param  object  $message  The decoded JSON from Fortnox.
     */
    public static function fromMessage(object $message): FortnoxEvent
    {
        $type = preg_replace('/-v\d+$/', '', $message->type ?? '');
        $event = self::EVENTS[$type] ?? UnknownEvent::class;

        return new $event($message);
    }
}
