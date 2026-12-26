<?php

namespace BernskioldMedia\Fortnox\WebSocket;

use BernskioldMedia\Fortnox\Events\Account\AccountCreated;
use BernskioldMedia\Fortnox\Events\Account\AccountDeleted;
use BernskioldMedia\Fortnox\Events\Account\AccountUpdated;
use BernskioldMedia\Fortnox\Events\Article\ArticleCreated;
use BernskioldMedia\Fortnox\Events\Article\ArticleDeleted;
use BernskioldMedia\Fortnox\Events\Article\ArticleUpdated;
use BernskioldMedia\Fortnox\Events\BureauActivity\BureauActivityCreated;
use BernskioldMedia\Fortnox\Events\BureauActivity\BureauActivityUpdated;
use BernskioldMedia\Fortnox\Events\BureauAssignment\BureauAssignmentCreated;
use BernskioldMedia\Fortnox\Events\BureauAssignment\BureauAssignmentDeleted;
use BernskioldMedia\Fortnox\Events\BureauAssignment\BureauAssignmentUpdated;
use BernskioldMedia\Fortnox\Events\CostCenter\CostCenterCreated;
use BernskioldMedia\Fortnox\Events\CostCenter\CostCenterDeleted;
use BernskioldMedia\Fortnox\Events\CostCenter\CostCenterUpdated;
use BernskioldMedia\Fortnox\Events\Currency\CurrencyCreated;
use BernskioldMedia\Fortnox\Events\Currency\CurrencyDeleted;
use BernskioldMedia\Fortnox\Events\Currency\CurrencyUpdated;
use BernskioldMedia\Fortnox\Events\Customer\CustomerCreated;
use BernskioldMedia\Fortnox\Events\Customer\CustomerDeleted;
use BernskioldMedia\Fortnox\Events\Customer\CustomerUpdated;
use BernskioldMedia\Fortnox\Events\FinancialYear\FinancialYearCreated;
use BernskioldMedia\Fortnox\Events\FinancialYear\FinancialYearDeleted;
use BernskioldMedia\Fortnox\Events\FinancialYear\FinancialYearUpdated;
use BernskioldMedia\Fortnox\Events\FortnoxEvent;
use BernskioldMedia\Fortnox\Events\InvoicePayment\InvoicePaymentBookkept;
use BernskioldMedia\Fortnox\Events\InvoicePayment\InvoicePaymentDeleted;
use BernskioldMedia\Fortnox\Events\Invoice\InvoiceBookkept;
use BernskioldMedia\Fortnox\Events\Invoice\InvoiceCancelled;
use BernskioldMedia\Fortnox\Events\Invoice\InvoiceCreated;
use BernskioldMedia\Fortnox\Events\Invoice\InvoiceUpdated;
use BernskioldMedia\Fortnox\Events\Offer\OfferCancelled;
use BernskioldMedia\Fortnox\Events\Offer\OfferCreated;
use BernskioldMedia\Fortnox\Events\Offer\OfferUpdated;
use BernskioldMedia\Fortnox\Events\Order\OrderCancelled;
use BernskioldMedia\Fortnox\Events\Order\OrderCreated;
use BernskioldMedia\Fortnox\Events\Order\OrderUpdated;
use BernskioldMedia\Fortnox\Events\Project\ProjectCreated;
use BernskioldMedia\Fortnox\Events\Project\ProjectDeleted;
use BernskioldMedia\Fortnox\Events\Project\ProjectUpdated;
use BernskioldMedia\Fortnox\Events\PushNotification\PushNotificationQueued;
use BernskioldMedia\Fortnox\Events\Reminder\ReminderSent;
use BernskioldMedia\Fortnox\Events\SupplierInvoice\SupplierInvoiceBookkept;
use BernskioldMedia\Fortnox\Events\SupplierInvoice\SupplierInvoiceCancelled;
use BernskioldMedia\Fortnox\Events\SupplierInvoice\SupplierInvoiceCreated;
use BernskioldMedia\Fortnox\Events\SupplierInvoice\SupplierInvoiceUpdated;
use BernskioldMedia\Fortnox\Events\Supplier\SupplierCreated;
use BernskioldMedia\Fortnox\Events\Supplier\SupplierDeleted;
use BernskioldMedia\Fortnox\Events\Supplier\SupplierUpdated;
use BernskioldMedia\Fortnox\Events\TermOfDelivery\TermOfDeliveryCreated;
use BernskioldMedia\Fortnox\Events\TermOfDelivery\TermOfDeliveryDeleted;
use BernskioldMedia\Fortnox\Events\TermOfDelivery\TermOfDeliveryUpdated;
use BernskioldMedia\Fortnox\Events\TermOfPayment\TermOfPaymentCreated;
use BernskioldMedia\Fortnox\Events\TermOfPayment\TermOfPaymentDeleted;
use BernskioldMedia\Fortnox\Events\TermOfPayment\TermOfPaymentUpdated;
use BernskioldMedia\Fortnox\Events\UnknownEvent;
use BernskioldMedia\Fortnox\Events\Voucher\VoucherCreated;
use BernskioldMedia\Fortnox\Events\Voucher\VoucherDeleted;
use BernskioldMedia\Fortnox\Events\Voucher\VoucherUpdated;
use BernskioldMedia\Fortnox\Events\WarehouseStockBalance\WarehouseStockBalanceChanged;
use BernskioldMedia\Fortnox\Events\WayOfDelivery\WayOfDeliveryCreated;
use BernskioldMedia\Fortnox\Events\WayOfDelivery\WayOfDeliveryDeleted;
use BernskioldMedia\Fortnox\Events\WayOfDelivery\WayOfDeliveryUpdated;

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
