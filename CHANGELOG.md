# Changelog

All notable changes to `laravel-fortnox` will be documented in this file.

## 0.3.0 - 2026-12-26

This release adds live events from Fortnox and every action in Fortnox's API.

### Check before you upgrade

- **Version 2 is the default.** Articles, invoices, offers and orders now use version 2 of Fortnox's API. It has the same fields as version 1 and adds bundles. Set `FORTNOX_VERSION=1` to keep version 1. (#36, #37)
- **Invoice PDFs are strings.** `print()`, `printReminder()` and `preview()` on invoices return the PDF as a string. They failed before. (#35)
- **Deletes return `true`.** `delete()` returned `false` for a record that Fortnox had deleted. (#31)
- **The cache store must support locks.** Processes now take turns to renew the access token. They must share a cache store such as Redis or the database. (#33)
- **There are new dependencies:** `ratchet/rfc6455`, `react/socket`, `react/event-loop` and `guzzlehttp/psr7`. (#30)

### Added

- `php artisan fortnox:listen` receives changes from Fortnox and dispatches an event for each one, such as `CustomerUpdated`. It covers all 19 topics and 60 event types. If you published the config file, add the new `events` section to it. (#30)
- Methods for all 451 operations in Fortnox's OpenAPI file: sales, registers, accounting, payroll, company, files, warehouse, time, recurring billing and more. The README lists them. (#35, #36, #37, #38, #39, #40, #41, #42)
- The `version` setting chooses version 1 or 2 of the endpoints that have both. (#36, #37)
- `FORTNOX_LOG_CHANNEL` chooses the log channel for the listener. (#30)

### Fixed

- Two processes could renew the access token at the same time, and the slower one failed. (#33)
- An event whose listener always failed blocked the events after it. The listener now skips it after five attempts and logs it. (#34)
- `all()` failed for lists without page information, such as account charts. (#35)
- Record numbers with a slash or a hash sign reached the wrong address. (#35)
- `create()` and `update()` ignored the query, such as the financial year. (#35)
- The README used wrong class names and commands. (#32)

**Full Changelog**: https://github.com/bernskiold/laravel-fortnox/compare/0.2.1...0.3.0

## 0.2.1 - 2026-11-20

### What's Changed

* Add PHP 8.5 and 8.6 support by @ErikBernskiold in https://github.com/bernskiold/laravel-fortnox/pull/28
* Support stable PHP 8.6 by @ErikBernskiold in https://github.com/bernskiold/laravel-fortnox/pull/29

**Full Changelog**: https://github.com/bernskiold/laravel-fortnox/compare/0.2.0...0.2.1

## 0.2.0 - 2026-10-22

### Fixed

- The `fortnox` Socialite driver failed to resolve on Laravel 13 with "No Socialite driver was specified.", breaking token refresh and every API call. Laravel 13 rebinds `extend()` callbacks to the manager, so the driver closure no longer relies on `$this`. (#27)

### Changed

- **Dropped Laravel 11 support.** Requires Laravel 12 or 13.
- Added `FortnoxSocialiteProvider::resolve()` as a typed accessor for the registered driver.
