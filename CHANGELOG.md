# Changelog

## 2.0.0 (unreleased)

Rewritten from scratch as `pdik/laravel-exact-online`; see [UPGRADE.md](UPGRADE.md).

- Own HTTP client on top of Laravel's instead of picqer/exact-php-client.
- Typed entities for 436 of the 437 documented endpoints, generated from Exact's reference.
- Multiple connections and divisions, with encrypted tokens and locked refreshes.
- Tokens, app registrations and sync cursors in tables of the package, in your own settings table or behind a contract.
- Rate limits, error limits and sequential calls shared between workers.
- Webhooks: subscriptions, signature checks, queueing and custom events.
- Incremental sync, including deletions.
- `ExactOnline::fake()` for tests, and Laravel Boost guidelines.
- Requires PHP 8.3 and Laravel 12 or later.
