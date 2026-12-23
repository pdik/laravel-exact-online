# Upgrading from version 1

Version 2 is a new package with a new API; there is no compatibility layer.

1. Replace `websmurf/laravel-exact-online` with `pdik/laravel-exact-online` and run the migrations.
2. Rename the settings:

   | Version 1 | Version 2 |
   | --- | --- |
   | `EXACT_CLIENT_ID` | `EXACT_ONLINE_CLIENT_ID` |
   | `EXACT_CLIENT_SECRET` | `EXACT_ONLINE_CLIENT_SECRET` |
   | `EXACT_COUNTRY_CODE` | `EXACT_ONLINE_REGION`; `co.uk` becomes `uk` and `com` becomes `us` |
   | `EXACT_DIVISION` | gone: chosen when connecting, change it with `ExactOnline::useDivision()` |
   | `EXACT_MULTI_USER` | gone: name a connection per user, `ExactOnline::client("user-{$id}")` |

3. Change the redirect URI in the Exact App Center to `/exact-online/callback`, or to a route of your own.
4. Connect again. Tokens from the JSON file or the users table are not imported.
5. Rewrite the calls:

   | Version 1 | Version 2 |
   | --- | --- |
   | `ExactOnline::Account()->get()` | `ExactOnline::crm()->accounts()->get()` |
   | `ExactOnline::Account()->find($id)` | `ExactOnline::crm()->accounts()->find($id)` |
   | `ExactOnline::Account()->filter("Status eq 'C'")` | `ExactOnline::crm()->accounts()->where('Status', 'C')->get()` |
   | `$account->save()` | `ExactOnline::crm()->accounts()->save($account)` |
   | `ExactOnline::connectionSetBaseUrl(...)` | `EXACT_ONLINE_REGION` or `EXACT_ONLINE_BASE_URL` |

Webhooks can only be received after you set `EXACT_ONLINE_WEBHOOK_SECRET`, which differs from the client secret.
