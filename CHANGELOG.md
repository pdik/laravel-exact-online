# Changelog

## 2.0.0-beta.1 (2026-12-24)

Rewritten from scratch as `pdik/laravel-exact-online`; see [UPGRADE.md](UPGRADE.md).

- Own HTTP client on top of Laravel's instead of picqer/exact-php-client.
- Typed entities for 436 of the 437 documented endpoints, generated from Exact's reference.
- Multiple connections and divisions, with encrypted tokens and locked refreshes.
- Tokens, app registrations and sync cursors in tables of the package, in your own settings table or behind a contract.
- Rate limits, error limits and sequential calls shared between workers.
- Webhooks: subscriptions, signature checks, queueing and custom events.
- Incremental sync, including deletions.
- `ExactOnline::fake()` for tests, which gives created records a key and can fail single records, and Laravel Boost guidelines.
- `Support\OutsideTransaction` for token stores of your own.
- Requires PHP 8.3 and Laravel 12 or later. Works with Guzzle 7 and 8.
