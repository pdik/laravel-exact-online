<?php

declare(strict_types=1);

namespace Pdik\ExactOnline\Facades;

use Illuminate\Support\Facades\Facade;

/**
 * @method static \Pdik\ExactOnline\Http\ExactClient client(?string $connection = null)
 * @method static string authorizationUrl(string $state, ?string $connection = null, bool $forceLogin = false)
 * @method static \Pdik\ExactOnline\Auth\Token authorize(string $code, ?string $connection = null, ?int $division = null)
 * @method static bool isConnected(?string $connection = null)
 * @method static void useDivision(int $division, ?string $connection = null)
 * @method static void disconnect(?string $connection = null)
 * @method static \Pdik\ExactOnline\Auth\Token keepAlive(?string $connection = null)
 * @method static \Pdik\ExactOnline\Webhooks\WebhookHandler webhooks()
 * @method static void replaceEvent(string $event, \Closure|string|false $replacement)
 * @method static void useEntity(string $entity, string $replacement)
 * @method static \Pdik\ExactOnline\Testing\ExactOnlineFake fake(int $division = 123456)
 * @method static \Pdik\ExactOnline\Http\ExactClient forDivision(int $division)
 * @method static int division()
 * @method static \Pdik\ExactOnline\Query\Builder<TEntity> query<TEntity of \Pdik\ExactOnline\Entities\Entity>(class-string<TEntity> $entity)
 * @method static \Pdik\ExactOnline\Entities\System\Me user()
 * @method static \Pdik\ExactOnline\Sync\Synchronizer synchronizer()
 * @method static \Pdik\ExactOnline\Webhooks\SubscriptionManager webhookSubscriptions()
 * @method static \Illuminate\Http\Client\Response get(string $path, array<string, mixed> $query = [])
 * @method static \Illuminate\Http\Client\Response post(string $path, array<string, mixed> $body)
 * @method static \Illuminate\Http\Client\Response put(string $path, array<string, mixed> $body)
 * @method static \Illuminate\Http\Client\Response delete(string $path)
 * @method static string download(string $url)
 * @method static \Illuminate\Http\Client\Response send(string $method, string $path, array<string, mixed> $query = [], ?array<string, mixed> $body = null, array<string, mixed> $headers = [])
 * @method static \Pdik\ExactOnline\Services\AccountancyService accountancy()
 * @method static \Pdik\ExactOnline\Services\ActivitiesService activities()
 * @method static \Pdik\ExactOnline\Services\AssetsService assets()
 * @method static \Pdik\ExactOnline\Services\BudgetService budget()
 * @method static \Pdik\ExactOnline\Services\BulkService bulk()
 * @method static \Pdik\ExactOnline\Services\CashflowService cashflow()
 * @method static \Pdik\ExactOnline\Services\CrmService crm()
 * @method static \Pdik\ExactOnline\Services\CustomFieldService customField()
 * @method static \Pdik\ExactOnline\Services\DocumentsService documents()
 * @method static \Pdik\ExactOnline\Services\FinancialService financial()
 * @method static \Pdik\ExactOnline\Services\FinancialTransactionService financialTransaction()
 * @method static \Pdik\ExactOnline\Services\GeneralService general()
 * @method static \Pdik\ExactOnline\Services\GeneralJournalEntryService generalJournalEntry()
 * @method static \Pdik\ExactOnline\Services\HrmService hrm()
 * @method static \Pdik\ExactOnline\Services\InventoryService inventory()
 * @method static \Pdik\ExactOnline\Services\LogisticsService logistics()
 * @method static \Pdik\ExactOnline\Services\MailboxService mailbox()
 * @method static \Pdik\ExactOnline\Services\ManufacturingService manufacturing()
 * @method static \Pdik\ExactOnline\Services\OpeningBalanceService openingBalance()
 * @method static \Pdik\ExactOnline\Services\PayrollService payroll()
 * @method static \Pdik\ExactOnline\Services\ProjectService project()
 * @method static \Pdik\ExactOnline\Services\PurchaseService purchase()
 * @method static \Pdik\ExactOnline\Services\PurchaseEntryService purchaseEntry()
 * @method static \Pdik\ExactOnline\Services\PurchaseOrderService purchaseOrder()
 * @method static \Pdik\ExactOnline\Services\ReadService read()
 * @method static \Pdik\ExactOnline\Services\SalesService sales()
 * @method static \Pdik\ExactOnline\Services\SalesEntryService salesEntry()
 * @method static \Pdik\ExactOnline\Services\SalesInvoiceService salesInvoice()
 * @method static \Pdik\ExactOnline\Services\SalesOrderService salesOrder()
 * @method static \Pdik\ExactOnline\Services\SubscriptionService subscription()
 * @method static \Pdik\ExactOnline\Services\SyncService sync()
 * @method static \Pdik\ExactOnline\Services\SystemService system()
 * @method static \Pdik\ExactOnline\Services\UsersService users()
 * @method static \Pdik\ExactOnline\Services\VatService vat()
 * @method static \Pdik\ExactOnline\Services\WorkflowService workflow()
 *
 * @see \Pdik\ExactOnline\ExactOnline
 */
final class ExactOnline extends Facade
{
    protected static function getFacadeAccessor(): string
    {
        return \Pdik\ExactOnline\ExactOnline::class;
    }
}
