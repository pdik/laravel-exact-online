---
name: exact-online-development
description: Work with Exact Online through pdik/laravel-exact-online. Use when connecting administrations, querying or booking records, handling webhooks, syncing data, customising events or testing any of these.
---

# Exact Online development

## Find the endpoint

Accessors follow Exact's services: `ExactOnline::{service}()->{resources}()`, for example `crm()->accounts()`. Read the
entity class in `vendor/pdik/laravel-exact-online/src/Entities/{Service}/` before using it. Its constants say what is allowed:
`KEY`, `METHODS`, `REQUIRED`, `READ_ONLY`, `CREATE_ONLY`, `RELATIONS`, `FILTERABLE`, `WEBHOOK`.

## Query and write

```php
$query = ExactOnline::client($connection)->forDivision($division)->salesInvoice()->salesInvoices();

$query->select('InvoiceID', 'AmountDC')->with('SalesInvoiceLines')->where('InvoiceDate', '>=', '2026-01-01')->lazy();

$entry = ExactOnline::salesEntry()->salesEntries()->create([
    'Customer' => $accountId, 'Journal' => '70', 'YourRef' => $invoice->number,
    'SalesEntryLines' => [['GLAccount' => $glAccountId, 'AmountFC' => 100.0]],
]);
$invoice->update(['exact_id' => $entry->key()]);
```

- Journals, GL accounts and VAT codes differ per administration: let each tenant choose them.
- Make creates idempotent: store the key, and search by `YourRef` after an `OutcomeUnknownException`.
- Credit notes need negative amounts. On sales and purchase entries `Type` is read-only, so leave it out; sales invoices
  (8021) and purchase invoices (such as 8031) do take a `Type`. Check `READ_ONLY` and `REQUIRED`.
- `Account::$Status`: C = customer, P = prospect, S = suspect. Suppliers are marked with `IsSupplier`.

## Webhooks

- Listen to `WebhookReceived` or map topics to app events in `exact-online.webhooks.events`.
- `$event->entity('ID', ...)` fetches the record; it is null for deletions.
- A creation arrives as `Update`. Handlers can run more than once.
- Own route: `return ExactOnline::webhooks()->handle($request, $connection);` without CSRF protection or authentication.
- Subscribe with `ExactOnline::client($c)->webhookSubscriptions()->ensure([Topic::Accounts], $httpsUrl)`; call
  `unsubscribeAll()` before `ExactOnline::disconnect($c)`.

## Sync

- List `Entities\Sync\*` classes under `exact-online.sync`, schedule `exact-online:sync`, and upsert in a synchronous
  `RecordsChanged` listener. Handle `RecordsDeleted` as well.
- Some sync feeds mix header rows (`LineNumber` 0) with lines.

## Jobs

Use the `ReleaseWhenThrottled` middleware with `retryUntil()` and `$maxExceptions`, not a low `$tries`. Every
attempt runs the whole job again: create one record per job, or skip what was already booked.

## Tests

```php
$exact = ExactOnline::fake()->returns(Account::class, [['ID' => $id, 'Name' => 'Acme']]);
$exact->assertSent('POST', SalesEntry::class, fn (array $body) => $body['Journal'] === '70');
$this->call('POST', $webhookUrl, content: $exact->webhook(Topic::Accounts, $id))->assertOk();
```

Include the real key property in `returns()` (`EntryID` for sales entries); unknown properties are refused. Created records
get a new key by themselves. Fail one record of a batch with `fails(SalesEntry::class, 400, 'Reason', when: fn (array $body) => ...)`.

## Storage

Tokens, cursors and app registrations go where `token_store`, `cursor_store` and `credentials_resolver` in
`config/exact-online.php` say. For a key/value settings table use the classes in `Pdik\ExactOnline\Settings` and describe
the table under `settings`; do not write a token store of your own for that.
