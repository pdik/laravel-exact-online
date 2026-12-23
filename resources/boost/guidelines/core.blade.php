## Exact Online (pdik/laravel-exact-online)

- All Exact Online traffic goes through the `Pdik\ExactOnline\Facades\ExactOnline` facade; do not call the API with `Http` directly.
- Property names are Exact's own (`AmountDC`, `EntryID`). Look them up in `Pdik\ExactOnline\Entities\{Service}\{Entity}`; never guess. The key is not always `ID`: use `$entity->key()`.
- Always `select()` only what you need. There are 60 calls a minute and 5000 a day per division: prefer `sync()` and `bulk()` endpoints or `whereIn` over a call per record.
- Pass calendar dates (`InvoiceDate`, `EntryDate`) as strings with `toDateString()`; date objects are converted to Dutch time.
- Do not catch `OutcomeUnknownException` to retry a create: look the record up by your own reference first.
- Activate the `exact-online-development` skill for queries, bookings, webhooks, sync, multi-tenant setups and tests.

@verbatim
<code-snippet name="Query Exact Online" lang="php">
ExactOnline::client($connection)->crm()->accounts()->select('ID', 'Name')->where('Status', 'C')->get();
</code-snippet>
@endverbatim
