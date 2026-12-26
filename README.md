# Laravel Fortnox

[![Latest Version on Packagist](https://img.shields.io/packagist/v/bernskioldmedia/laravel-fortnox.svg?style=flat-square)](https://packagist.org/packages/bernskioldmedia/laravel-fortnox)
[![GitHub Tests Action Status](https://img.shields.io/github/workflow/status/bernskioldmedia/laravel-fortnox/run-tests?label=tests)](https://github.com/bernskioldmedia/laravel-fortnox/actions?query=workflow%3Arun-tests+branch%3Amain)
[![GitHub Code Style Action Status](https://img.shields.io/github/workflow/status/bernskioldmedia/laravel-fortnox/Check%20&%20fix%20styling?label=code%20style)](https://github.com/bernskioldmedia/laravel-fortnox/actions?query=workflow%3A"Check+%26+fix+styling"+branch%3Amain)
[![Total Downloads](https://img.shields.io/packagist/dt/bernskioldmedia/laravel-fortnox.svg?style=flat-square)](https://packagist.org/packages/bernskioldmedia/laravel-fortnox)

A Laravel package to consume the Fortnox API.

## Installation

You can install the package via composer:

```bash
composer require bernskioldmedia/laravel-fortnox
```

Publishing the config file is optional. You can publish the config file with:

```bash
php artisan vendor:publish --tag="fortnox-config"
```

You need to set your Fortnox app credentials in your `.env` file. You can obtain these credentials by creating an
application in the Fortnox Developer Portal.

You also need to set which scopes you want to request access to. The scopes you can request are listed in the
[Fortnox API documentation](https://www.fortnox.se/developer/guides-and-good-to-know/scopes).

```dotenv
FORTNOX_CLIENT_ID=your-client-id
FORTNOX_CLIENT_SECRET=your-client-secret
FORTNOX_SCOPES=scope1,scope2,scope3
```

Finally, you should register the command that refreshes access tokens automatically.

In your `routes/console.php` file:

```php
use BernskioldMedia\Fortnox\Commands\RefreshFortnoxAccessToken;
use Illuminate\Support\Facades\Schedule;

// Refresh the Fortnox access token before it expires.
Schedule::command(RefreshFortnoxAccessToken::class)->everyMinute()->withoutOverlapping();
```

If your app still has an `app/Console/Kernel.php` file, you can register it there instead:

```php
use BernskioldMedia\Fortnox\Commands\RefreshFortnoxAccessToken;

protected function schedule(Schedule $schedule)
{
    // Refresh the Fortnox access token before it expires.
    $schedule->command(RefreshFortnoxAccessToken::class)->everyMinute()->withoutOverlapping();
}
```

## Usage

### Basic Usage

You can use the provided `Fortnox` facade to access the support endpoints. For example, to get a list of invoices:

```php
use BernskioldMedia\Fortnox\Facades\Fortnox;

// This will return a collection of invoices.
$invoices = Fortnox::invoices()->all()->get();
```

Each resource has the actions that Fortnox offers for it, such as `all()`, `get()`, `create()`, `update()` and
`delete()`. Send a record the way Fortnox documents it, inside its key:

```php
$offer = Fortnox::offers()->create(['Offer' => ['CustomerNumber' => '1', 'OfferRows' => [/* ... */]]]);

Fortnox::offers()->sendViaEmail($offer->DocumentNumber);
Fortnox::offers()->createOrder($offer->DocumentNumber);
```

Filter a list before you fetch it. Use `search()` for a parameter that has no method of its own:

```php
Fortnox::orders()->notInvoiced()->from(now()->subMonth())->search('customernumber', '1')->page(2)->all();
```

`print()` and `preview()` return the PDF as a string. Articles, invoices, offers and orders have two versions in
Fortnox. The package uses version 2. Set `FORTNOX_VERSION=1` in your `.env` file to use version 1 of all of them.

Upload and download files with their contents as a string:

```php
$file = Fortnox::inbox()->upload(file_get_contents($path), 'receipt.pdf', folderId: 'inbox_v');

$contents = Fortnox::inbox()->download($file->Id);
```

### Resources

These are the methods of the facade, by area:

| Area | Methods |
| --- | --- |
| Sales | `contractAccruals`, `contracts`, `contractTemplates`, `customerReferences`, `customers`, `invoiceAccruals`, `invoicePayments`, `invoices`, `noxFinansInvoices`, `offers`, `orders`, `taxReductions` |
| Registers | `articleFileConnections`, `articles`, `articleUrlConnections`, `costCenters`, `currencies`, `labels`, `modesOfPayments`, `priceLists`, `prices`, `printTemplates`, `projects`, `termsOfDeliveries`, `termsOfPayments`, `units`, `wayOfDeliveries` |
| Accounting | `accountCharts`, `accounts`, `financialYears`, `preDefinedAccounts`, `preDefinedVoucherSeries`, `sie`, `voucherFileConnections`, `vouchers`, `voucherSeries` |
| Purchasing | `supplierInvoiceAccruals`, `supplierInvoiceExternalUrlConnections`, `supplierInvoiceFileConnections`, `supplierInvoicePayments`, `supplierInvoices`, `suppliers` |
| Assets | `assetFileConnections`, `assets`, `assetTypes` |
| Payroll | `absenceTransactions`, `attendanceTransactions`, `employees`, `expenses`, `salaryTransactions`, `scheduleTimes`, `vacationDebtBasis` |
| Company | `companyInformation`, `companySettings`, `emailSenders`, `euVatLimitRegulation`, `lockedPeriod`, `me` |
| Files | `archive`, `fileAttachments`, `inbox` |
| Warehouse | `customDocumentTypes`, `customInboundDocuments`, `customOutboundDocuments`, `incomingGoods`, `manualDeliveries`, `manualInboundDeliveries`, `manualOutboundDeliveries`, `productionOrders`, `purchaseOrders`, `stockBalances`, `stockPoints`, `stockTakings`, `stockTransfers`, `warehouseStatus` |
| Recurring billing | `recurringInvoiceRequests`, `recurrings` |
| Time | `articleRegistrations`, `timeRegistrations` |
| For banks | `bankProcessOrders`, `bankProcessStartOrders`, `bankProcessWebhooks` |
| For developers | `integrations` |

### Changing the token storage

By default the package will store the access token in the Laravel cache. However, you can change this storage provider,
either to one of the built-in providers or to a custom one.

To create a custom token storage provider, you need to implement the `BernskioldMedia\Fortnox\Contracts\TokenStorage`
interface. You can then register your custom provider in the `fortnox.php` config file under the `storage_provider` key.

The build-in storage providers are:

- `BernskioldMedia\Fortnox\TokenStorage\CacheTokenStorage`: Uses Laravel's cache to store the token.
- `BernskioldMedia\Fortnox\TokenStorage\LaravelSettingsStorage`: Uses Spatie's Laravel Settings package to store
  the token.

Both of these providers offer configuration settings in the `fortnox.php` config file.

### Listening for changes in Fortnox

Fortnox announces changes over a WebSocket. Choose the topics you need in the `fortnox.php` config file. Each topic
needs its scope, and the [Fortnox documentation](https://www.fortnox.se/developer/guides-and-good-to-know/websockets)
lists them. The package supports all of them, as cases of `BernskioldMedia\Fortnox\Enums\EventTopic`.

```php
'events' => [
    'topics' => [EventTopic::Customers, EventTopic::Invoices],
],
```

Keep the listener running with a process monitor such as Supervisor:

```bash
php artisan fortnox:listen
```

The command dispatches an event for each change, such as `CustomerUpdated` or `InvoicePaymentBookkept`. Listen to the
ones you need. An event only identifies the record, so fetch its current values from the API:

```php
use BernskioldMedia\Fortnox\Events\Customer\CustomerUpdated;

class SyncCustomer
{
    public function handle(CustomerUpdated $event): void
    {
        FetchCustomer::dispatch($event->entityId);
    }
}
```

Each record has its own namespace in `BernskioldMedia\Fortnox\Events`, such as `Customer` for `CustomerUpdated`:

| Topic | Events |
| --- | --- |
| `articles` | `Article\ArticleCreated`, `Article\ArticleUpdated`, `Article\ArticleDeleted` |
| `bureau-activities` | `BureauActivity\BureauActivityCreated`, `BureauActivity\BureauActivityUpdated` |
| `bureau-assignments` | `BureauAssignment\BureauAssignmentCreated`, `BureauAssignment\BureauAssignmentUpdated`, `BureauAssignment\BureauAssignmentDeleted` |
| `cost-centers` | `CostCenter\CostCenterCreated`, `CostCenter\CostCenterUpdated`, `CostCenter\CostCenterDeleted` |
| `currencies` | `Currency\CurrencyCreated`, `Currency\CurrencyUpdated`, `Currency\CurrencyDeleted` |
| `customers` | `Customer\CustomerCreated`, `Customer\CustomerUpdated`, `Customer\CustomerDeleted` |
| `financial-years` | `FinancialYear\FinancialYearCreated`, `FinancialYear\FinancialYearUpdated`, `FinancialYear\FinancialYearDeleted`, `Account\AccountCreated`, `Account\AccountUpdated`, `Account\AccountDeleted` |
| `invoices` | `Invoice\InvoiceCreated`, `Invoice\InvoiceUpdated`, `Invoice\InvoiceCancelled`, `Invoice\InvoiceBookkept`, `InvoicePayment\InvoicePaymentBookkept`, `InvoicePayment\InvoicePaymentDeleted`, `Reminder\ReminderSent` |
| `messages` | `PushNotification\PushNotificationQueued` |
| `offers` | `Offer\OfferCreated`, `Offer\OfferUpdated`, `Offer\OfferCancelled` |
| `orders` | `Order\OrderCreated`, `Order\OrderUpdated`, `Order\OrderCancelled` |
| `projects` | `Project\ProjectCreated`, `Project\ProjectUpdated`, `Project\ProjectDeleted` |
| `suppliers` | `Supplier\SupplierCreated`, `Supplier\SupplierUpdated`, `Supplier\SupplierDeleted` |
| `supplier-invoices` | `SupplierInvoice\SupplierInvoiceCreated`, `SupplierInvoice\SupplierInvoiceUpdated`, `SupplierInvoice\SupplierInvoiceCancelled`, `SupplierInvoice\SupplierInvoiceBookkept` |
| `termsofdeliveries` | `TermOfDelivery\TermOfDeliveryCreated`, `TermOfDelivery\TermOfDeliveryUpdated`, `TermOfDelivery\TermOfDeliveryDeleted` |
| `termsofpayments` | `TermOfPayment\TermOfPaymentCreated`, `TermOfPayment\TermOfPaymentUpdated`, `TermOfPayment\TermOfPaymentDeleted` |
| `vouchers` | `Voucher\VoucherCreated`, `Voucher\VoucherUpdated`, `Voucher\VoucherDeleted` |
| `warehouse-stockbalances` | `WarehouseStockBalance\WarehouseStockBalanceChanged` |
| `waysofdeliveries` | `WayOfDelivery\WayOfDeliveryCreated`, `WayOfDelivery\WayOfDeliveryUpdated`, `WayOfDelivery\WayOfDeliveryDeleted` |

Every event has `$entityId`, `$tenantId` and `$payload`, which is the whole message. Some have more, which are null if Fortnox
leaves them out:

| Events | Extra properties |
| --- | --- |
| `Account*` | `$year`, `$id` |
| `Voucher*` | `$year`, `$series`, `$id` |
| `InvoicePayment*` | `$invoiceId`, and `$fullyPaid` when bookkept |

A type that Fortnox adds later dispatches an `UnknownEvent`, with the type in `$event->payload->type`.

To handle all events in one place, use a wildcard:

```php
Event::listen('BernskioldMedia\Fortnox\Events\*', function (string $name, array $data) {
    [$event] = $data;
});
```

Keep listeners fast by queueing the work, because the command handles one event at a time. An event can arrive more than
once. If a listener throws an exception, the command reconnects after 15 seconds and Fortnox sends the event again. After five
failed attempts, the command reports the exception, logs the skipped event and continues with the next one.

After a pause, Fortnox replays the events you missed, up to 14 days back. The position is stored in the cache by
default. To store it elsewhere, implement `BernskioldMedia\Fortnox\Contracts\EventOffsetStorage` and set it as
`events.offset_storage` in the config. Call `deleteOffsets()` on it when you connect another Fortnox company.

The command logs connections, received events and problems. Set `FORTNOX_LOG_CHANNEL` to one of your log channels to
separate them from the rest of your logs. Tokens and secrets are never logged.

`BernskioldMedia\Fortnox\Commands\ListenForEvents::isListening()` tells whether the listener is connected.

### Acting as user or application

The package supports both accessing the API as a Fortnox user or as a system application (via a service account).
By default the package will act as a service account, but you may change this by changing the `use_service_account`
option in the config file to `false`.

## Testing

```bash
composer test
```

## Changelog

Please see [CHANGELOG](CHANGELOG.md) for more information on what has changed recently.

## Credits

- [Bernskiold Media](https://github.com/bernskioldmedia)
- [All Contributors](../../contributors)

## License

The MIT License (MIT). Please see [License File](LICENSE.md) for more information.
