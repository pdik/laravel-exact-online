<?php

declare(strict_types=1);

namespace Pdik\ExactOnline\Services;

use Pdik\ExactOnline\Entities\Read\CrmAccountDocument;
use Pdik\ExactOnline\Entities\Read\CrmAccountDocumentFolder;
use Pdik\ExactOnline\Entities\Read\CrmAccountDocumentsCount;
use Pdik\ExactOnline\Entities\Read\CrmDefaultAddressForAccount;
use Pdik\ExactOnline\Entities\Read\CrmDocument;
use Pdik\ExactOnline\Entities\Read\CrmDocumentsAttachment;
use Pdik\ExactOnline\Entities\Read\CrmOpportunityContact;
use Pdik\ExactOnline\Entities\Read\CrmOpportunityDocument;
use Pdik\ExactOnline\Entities\Read\CrmOpportunityDocumentsCount;
use Pdik\ExactOnline\Entities\Read\FinancialAgingOverview;
use Pdik\ExactOnline\Entities\Read\FinancialAgingOverviewByAccount;
use Pdik\ExactOnline\Entities\Read\FinancialAgingPayablesList;
use Pdik\ExactOnline\Entities\Read\FinancialAgingPayablesListByAgeGroup;
use Pdik\ExactOnline\Entities\Read\FinancialAgingReceivablesList;
use Pdik\ExactOnline\Entities\Read\FinancialAgingReceivablesListByAgeGroup;
use Pdik\ExactOnline\Entities\Read\FinancialJournalStatusByFinancialPeriod;
use Pdik\ExactOnline\Entities\Read\FinancialJournalStatusList;
use Pdik\ExactOnline\Entities\Read\FinancialOutstandingInvoicesOverview;
use Pdik\ExactOnline\Entities\Read\FinancialPayablesList;
use Pdik\ExactOnline\Entities\Read\FinancialPayablesListByAccount;
use Pdik\ExactOnline\Entities\Read\FinancialPayablesListByAccountAndAgeGroup;
use Pdik\ExactOnline\Entities\Read\FinancialPayablesListByAgeGroup;
use Pdik\ExactOnline\Entities\Read\FinancialProfitLossOverview;
use Pdik\ExactOnline\Entities\Read\FinancialReceivablesList;
use Pdik\ExactOnline\Entities\Read\FinancialReceivablesListByAccount;
use Pdik\ExactOnline\Entities\Read\FinancialReceivablesListByAccountAndAgeGroup;
use Pdik\ExactOnline\Entities\Read\FinancialReceivablesListByAgeGroup;
use Pdik\ExactOnline\Entities\Read\FinancialReportingBalanceByClassification;
use Pdik\ExactOnline\Entities\Read\FinancialReturn;
use Pdik\ExactOnline\Entities\Read\FinancialRevenueList;
use Pdik\ExactOnline\Entities\Read\FinancialRevenueListByYear;
use Pdik\ExactOnline\Entities\Read\FinancialRevenueListByYearAndStatus;
use Pdik\ExactOnline\Entities\Read\LogisticsAccountItem;
use Pdik\ExactOnline\Entities\Read\LogisticsItemDetailsByID;
use Pdik\ExactOnline\Entities\Read\LogisticsItemExtraField;
use Pdik\ExactOnline\Entities\Read\LogisticsSalesItemPrice;
use Pdik\ExactOnline\Entities\Read\LogisticsStockPosition;
use Pdik\ExactOnline\Entities\Read\MailboxDefaultMailbox;
use Pdik\ExactOnline\Entities\Read\MailboxPreferredMailbox;
use Pdik\ExactOnline\Entities\Read\MailboxPreferredMailboxForOperation;
use Pdik\ExactOnline\Entities\Read\ManufacturingRecentTimeTransaction;
use Pdik\ExactOnline\Entities\Read\ManufacturingShopOrderRoutingStepPlansAvailableToWork;
use Pdik\ExactOnline\Entities\Read\ManufacturingStartedTimedTimeTransaction;
use Pdik\ExactOnline\Entities\Read\PayrollEmploymentContractFlexPhasesOnFocusDate;
use Pdik\ExactOnline\Entities\Read\PayrollEmploymentEndReasonsOnFocusDate;
use Pdik\ExactOnline\Entities\Read\ProjectCostEntryExpensesByProject;
use Pdik\ExactOnline\Entities\Read\ProjectCostEntryRecentAccount;
use Pdik\ExactOnline\Entities\Read\ProjectCostEntryRecentAccountsByProject;
use Pdik\ExactOnline\Entities\Read\ProjectCostEntryRecentCostType;
use Pdik\ExactOnline\Entities\Read\ProjectCostEntryRecentCostTypesByProject;
use Pdik\ExactOnline\Entities\Read\ProjectCostEntryRecentExpensesByProject;
use Pdik\ExactOnline\Entities\Read\ProjectCostEntryRecentProject;
use Pdik\ExactOnline\Entities\Read\ProjectCostsByDate;
use Pdik\ExactOnline\Entities\Read\ProjectCostsById;
use Pdik\ExactOnline\Entities\Read\ProjectCostType;
use Pdik\ExactOnline\Entities\Read\ProjectCostTypesByDate;
use Pdik\ExactOnline\Entities\Read\ProjectCostTypesByProjectAndDate;
use Pdik\ExactOnline\Entities\Read\ProjectHourCostType;
use Pdik\ExactOnline\Entities\Read\ProjectHourEntryActivitiesByProject;
use Pdik\ExactOnline\Entities\Read\ProjectHourEntryRecentAccount;
use Pdik\ExactOnline\Entities\Read\ProjectHourEntryRecentAccountsByProject;
use Pdik\ExactOnline\Entities\Read\ProjectHourEntryRecentActivitiesByProject;
use Pdik\ExactOnline\Entities\Read\ProjectHourEntryRecentHourType;
use Pdik\ExactOnline\Entities\Read\ProjectHourEntryRecentHourTypesByProject;
use Pdik\ExactOnline\Entities\Read\ProjectHourEntryRecentProject;
use Pdik\ExactOnline\Entities\Read\ProjectHoursByDate;
use Pdik\ExactOnline\Entities\Read\ProjectHoursById;
use Pdik\ExactOnline\Entities\Read\ProjectHourType;
use Pdik\ExactOnline\Entities\Read\ProjectHourTypesByDate;
use Pdik\ExactOnline\Entities\Read\ProjectHourTypesByProjectAndDate;
use Pdik\ExactOnline\Entities\Read\ProjectRecentCost;
use Pdik\ExactOnline\Entities\Read\ProjectRecentCostsByNumberOfWeeks;
use Pdik\ExactOnline\Entities\Read\ProjectRecentCostsByNumberOfWeeksByDate;
use Pdik\ExactOnline\Entities\Read\ProjectRecentHour;
use Pdik\ExactOnline\Entities\Read\ProjectRecentHoursByNumberOfWeeks;
use Pdik\ExactOnline\Entities\Read\ProjectRecentHoursByNumberOfWeeksByDate;
use Pdik\ExactOnline\Entities\Read\ProjectTimeAndBillingAccountDetail;
use Pdik\ExactOnline\Entities\Read\ProjectTimeAndBillingAccountDetailsByID;
use Pdik\ExactOnline\Entities\Read\ProjectTimeAndBillingActivitiesAndExpense;
use Pdik\ExactOnline\Entities\Read\ProjectTimeAndBillingEntryAccount;
use Pdik\ExactOnline\Entities\Read\ProjectTimeAndBillingEntryAccountsByDate;
use Pdik\ExactOnline\Entities\Read\ProjectTimeAndBillingEntryAccountsByProjectAndDate;
use Pdik\ExactOnline\Entities\Read\ProjectTimeAndBillingEntryProject;
use Pdik\ExactOnline\Entities\Read\ProjectTimeAndBillingEntryProjectsByAccountAndDate;
use Pdik\ExactOnline\Entities\Read\ProjectTimeAndBillingEntryProjectsByDate;
use Pdik\ExactOnline\Entities\Read\ProjectTimeAndBillingEntryRecentAccount;
use Pdik\ExactOnline\Entities\Read\ProjectTimeAndBillingEntryRecentActivitiesAndExpense;
use Pdik\ExactOnline\Entities\Read\ProjectTimeAndBillingEntryRecentHourCostType;
use Pdik\ExactOnline\Entities\Read\ProjectTimeAndBillingEntryRecentProject;
use Pdik\ExactOnline\Entities\Read\ProjectTimeAndBillingItemDetail;
use Pdik\ExactOnline\Entities\Read\ProjectTimeAndBillingItemDetailsByID;
use Pdik\ExactOnline\Entities\Read\ProjectTimeAndBillingProjectDetail;
use Pdik\ExactOnline\Entities\Read\ProjectTimeAndBillingProjectDetailsByID;
use Pdik\ExactOnline\Entities\Read\ProjectTimeAndBillingRecentProject;
use Pdik\ExactOnline\Entities\Read\ProjectWBSByProject;
use Pdik\ExactOnline\Entities\Read\ProjectWBSByProjectAndWBS;
use Pdik\ExactOnline\Entities\Read\SalesInvoiceInvoiceSalesOrderResult;
use Pdik\ExactOnline\Entities\Read\SyncTimestamp;
use Pdik\ExactOnline\Query\Builder;

/** Generated by tools/generate.php. */
final readonly class ReadService extends Service
{
    /**
     * /api/v1/{division}/read/crm/AccountDocumentFolders (GET)
     *
     * @return Builder<CrmAccountDocumentFolder>
     */
    public function crmAccountDocumentFolders(string $accountId): Builder
    {
        return $this->client->query(CrmAccountDocumentFolder::class)->withParameters([
            'accountId' => ['guid', $accountId],
        ]);
    }

    /**
     * /api/v1/{division}/read/crm/AccountDocuments (GET)
     *
     * @return Builder<CrmAccountDocument>
     */
    public function crmAccountDocuments(?string $accountId = null, ?string $searchText = null, ?bool $useFullTextSearch = null): Builder
    {
        return $this->client->query(CrmAccountDocument::class)->withParameters([
            'accountId' => ['guid', $accountId],
            'searchText' => ['string', $searchText],
            'useFullTextSearch' => ['bool', $useFullTextSearch],
        ]);
    }

    /**
     * /api/v1/{division}/read/crm/AccountDocumentsCount (GET)
     *
     * @return Builder<CrmAccountDocumentsCount>
     */
    public function crmAccountDocumentsCount(?string $accountId = null, ?string $searchText = null, ?bool $useFullTextSearch = null): Builder
    {
        return $this->client->query(CrmAccountDocumentsCount::class)->withParameters([
            'accountId' => ['guid', $accountId],
            'searchText' => ['string', $searchText],
            'useFullTextSearch' => ['bool', $useFullTextSearch],
        ]);
    }

    /**
     * /api/v1/{division}/read/crm/DefaultAddressForAccount (GET)
     *
     * @return Builder<CrmDefaultAddressForAccount>
     */
    public function crmDefaultAddressForAccount(?string $accountId = null, ?int $addressType = null): Builder
    {
        return $this->client->query(CrmDefaultAddressForAccount::class)->withParameters([
            'accountId' => ['guid', $accountId],
            'addressType' => ['int', $addressType],
        ]);
    }

    /**
     * /api/v1/{division}/read/crm/Documents (GET)
     *
     * @return Builder<CrmDocument>
     */
    public function crmDocuments(): Builder
    {
        return $this->client->query(CrmDocument::class);
    }

    /**
     * /api/v1/{division}/read/crm/DocumentsAttachments (GET)
     *
     * @return Builder<CrmDocumentsAttachment>
     */
    public function crmDocumentsAttachments(): Builder
    {
        return $this->client->query(CrmDocumentsAttachment::class);
    }

    /**
     * /api/v1/{division}/read/crm/OpportunityContacts (GET)
     *
     * @return Builder<CrmOpportunityContact>
     */
    public function crmOpportunityContacts(): Builder
    {
        return $this->client->query(CrmOpportunityContact::class);
    }

    /**
     * /api/v1/{division}/read/crm/OpportunityDocuments (GET)
     *
     * @return Builder<CrmOpportunityDocument>
     */
    public function crmOpportunityDocuments(?string $opportunityId = null, ?string $searchText = null): Builder
    {
        return $this->client->query(CrmOpportunityDocument::class)->withParameters([
            'opportunityId' => ['guid', $opportunityId],
            'searchText' => ['string', $searchText],
        ]);
    }

    /**
     * /api/v1/{division}/read/crm/OpportunityDocumentsCount (GET)
     *
     * @return Builder<CrmOpportunityDocumentsCount>
     */
    public function crmOpportunityDocumentsCount(?string $opportunityId = null, ?string $searchText = null): Builder
    {
        return $this->client->query(CrmOpportunityDocumentsCount::class)->withParameters([
            'opportunityId' => ['guid', $opportunityId],
            'searchText' => ['string', $searchText],
        ]);
    }

    /**
     * /api/v1/{division}/read/financial/AgingOverview (GET)
     *
     * @return Builder<FinancialAgingOverview>
     */
    public function financialAgingOverview(): Builder
    {
        return $this->client->query(FinancialAgingOverview::class);
    }

    /**
     * /api/v1/{division}/read/financial/AgingOverviewByAccount (GET)
     *
     * @return Builder<FinancialAgingOverviewByAccount>
     */
    public function financialAgingOverviewByAccount(string $accountId): Builder
    {
        return $this->client->query(FinancialAgingOverviewByAccount::class)->withParameters([
            'accountId' => ['guid', $accountId],
        ]);
    }

    /**
     * /api/v1/{division}/read/financial/AgingPayablesList (GET)
     *
     * @return Builder<FinancialAgingPayablesList>
     */
    public function financialAgingPayablesList(): Builder
    {
        return $this->client->query(FinancialAgingPayablesList::class);
    }

    /**
     * /api/v1/{division}/read/financial/AgingPayablesListByAgeGroup (GET)
     *
     * @return Builder<FinancialAgingPayablesListByAgeGroup>
     */
    public function financialAgingPayablesListByAgeGroup(int $ageGroup): Builder
    {
        return $this->client->query(FinancialAgingPayablesListByAgeGroup::class)->withParameters([
            'ageGroup' => ['int', $ageGroup],
        ]);
    }

    /**
     * /api/v1/{division}/read/financial/AgingReceivablesList (GET)
     *
     * @return Builder<FinancialAgingReceivablesList>
     */
    public function financialAgingReceivablesList(): Builder
    {
        return $this->client->query(FinancialAgingReceivablesList::class);
    }

    /**
     * /api/v1/{division}/read/financial/AgingReceivablesListByAgeGroup (GET)
     *
     * @return Builder<FinancialAgingReceivablesListByAgeGroup>
     */
    public function financialAgingReceivablesListByAgeGroup(int $ageGroup): Builder
    {
        return $this->client->query(FinancialAgingReceivablesListByAgeGroup::class)->withParameters([
            'ageGroup' => ['int', $ageGroup],
        ]);
    }

    /**
     * /api/v1/{division}/read/financial/JournalStatusByFinancialPeriod (GET)
     *
     * @return Builder<FinancialJournalStatusByFinancialPeriod>
     */
    public function financialJournalStatusByFinancialPeriod(): Builder
    {
        return $this->client->query(FinancialJournalStatusByFinancialPeriod::class);
    }

    /**
     * /api/v1/{division}/read/financial/JournalStatusList (GET)
     *
     * @return Builder<FinancialJournalStatusList>
     */
    public function financialJournalStatusList(): Builder
    {
        return $this->client->query(FinancialJournalStatusList::class);
    }

    /**
     * /api/v1/{division}/read/financial/OutstandingInvoicesOverview (GET)
     *
     * @return Builder<FinancialOutstandingInvoicesOverview>
     */
    public function financialOutstandingInvoicesOverview(): Builder
    {
        return $this->client->query(FinancialOutstandingInvoicesOverview::class);
    }

    /**
     * /api/v1/{division}/read/financial/PayablesList (GET)
     *
     * @return Builder<FinancialPayablesList>
     */
    public function financialPayablesList(): Builder
    {
        return $this->client->query(FinancialPayablesList::class);
    }

    /**
     * /api/v1/{division}/read/financial/PayablesListByAccount (GET)
     *
     * @return Builder<FinancialPayablesListByAccount>
     */
    public function financialPayablesListByAccount(string $accountId): Builder
    {
        return $this->client->query(FinancialPayablesListByAccount::class)->withParameters([
            'accountId' => ['guid', $accountId],
        ]);
    }

    /**
     * /api/v1/{division}/read/financial/PayablesListByAccountAndAgeGroup (GET)
     *
     * @return Builder<FinancialPayablesListByAccountAndAgeGroup>
     */
    public function financialPayablesListByAccountAndAgeGroup(?string $accountId = null, ?int $ageGroup = null): Builder
    {
        return $this->client->query(FinancialPayablesListByAccountAndAgeGroup::class)->withParameters([
            'accountId' => ['guid', $accountId],
            'ageGroup' => ['int', $ageGroup],
        ]);
    }

    /**
     * /api/v1/{division}/read/financial/PayablesListByAgeGroup (GET)
     *
     * @return Builder<FinancialPayablesListByAgeGroup>
     */
    public function financialPayablesListByAgeGroup(int $ageGroup): Builder
    {
        return $this->client->query(FinancialPayablesListByAgeGroup::class)->withParameters([
            'ageGroup' => ['int', $ageGroup],
        ]);
    }

    /**
     * /api/v1/{division}/read/financial/ProfitLossOverview (GET)
     *
     * @return Builder<FinancialProfitLossOverview>
     */
    public function financialProfitLossOverview(): Builder
    {
        return $this->client->query(FinancialProfitLossOverview::class);
    }

    /**
     * /api/v1/{division}/read/financial/ReceivablesList (GET)
     *
     * @return Builder<FinancialReceivablesList>
     */
    public function financialReceivablesList(): Builder
    {
        return $this->client->query(FinancialReceivablesList::class);
    }

    /**
     * /api/v1/{division}/read/financial/ReceivablesListByAccount (GET)
     *
     * @return Builder<FinancialReceivablesListByAccount>
     */
    public function financialReceivablesListByAccount(string $accountId): Builder
    {
        return $this->client->query(FinancialReceivablesListByAccount::class)->withParameters([
            'accountId' => ['guid', $accountId],
        ]);
    }

    /**
     * /api/v1/{division}/read/financial/ReceivablesListByAccountAndAgeGroup (GET)
     *
     * @return Builder<FinancialReceivablesListByAccountAndAgeGroup>
     */
    public function financialReceivablesListByAccountAndAgeGroup(?string $accountId = null, ?int $ageGroup = null): Builder
    {
        return $this->client->query(FinancialReceivablesListByAccountAndAgeGroup::class)->withParameters([
            'accountId' => ['guid', $accountId],
            'ageGroup' => ['int', $ageGroup],
        ]);
    }

    /**
     * /api/v1/{division}/read/financial/ReceivablesListByAgeGroup (GET)
     *
     * @return Builder<FinancialReceivablesListByAgeGroup>
     */
    public function financialReceivablesListByAgeGroup(int $ageGroup): Builder
    {
        return $this->client->query(FinancialReceivablesListByAgeGroup::class)->withParameters([
            'ageGroup' => ['int', $ageGroup],
        ]);
    }

    /**
     * /api/v1/{division}/read/financial/ReportingBalanceByClassification (GET)
     *
     * @return Builder<FinancialReportingBalanceByClassification>
     */
    public function financialReportingBalanceByClassification(?string $glScheme = null, ?int $reportingYear = null): Builder
    {
        return $this->client->query(FinancialReportingBalanceByClassification::class)->withParameters([
            'glScheme' => ['guid', $glScheme],
            'reportingYear' => ['int', $reportingYear],
        ]);
    }

    /**
     * /api/v1/{division}/read/financial/Returns (GET)
     *
     * @return Builder<FinancialReturn>
     */
    public function financialReturns(): Builder
    {
        return $this->client->query(FinancialReturn::class);
    }

    /**
     * /api/v1/{division}/read/financial/RevenueList (GET)
     *
     * @return Builder<FinancialRevenueList>
     */
    public function financialRevenueList(): Builder
    {
        return $this->client->query(FinancialRevenueList::class);
    }

    /**
     * /api/v1/{division}/read/financial/RevenueListByYear (GET)
     *
     * @return Builder<FinancialRevenueListByYear>
     */
    public function financialRevenueListByYear(int $year): Builder
    {
        return $this->client->query(FinancialRevenueListByYear::class)->withParameters([
            'year' => ['int', $year],
        ]);
    }

    /**
     * /api/v1/{division}/read/financial/RevenueListByYearAndStatus (GET)
     *
     * @return Builder<FinancialRevenueListByYearAndStatus>
     */
    public function financialRevenueListByYearAndStatus(?int $year = null, ?bool $afterEntry = null): Builder
    {
        return $this->client->query(FinancialRevenueListByYearAndStatus::class)->withParameters([
            'year' => ['int', $year],
            'afterEntry' => ['bool', $afterEntry],
        ]);
    }

    /**
     * /api/v1/{division}/read/logistics/AccountItems (GET)
     *
     * @return Builder<LogisticsAccountItem>
     */
    public function logisticsAccountItems(string $accountId): Builder
    {
        return $this->client->query(LogisticsAccountItem::class)->withParameters([
            'accountId' => ['guid', $accountId],
        ]);
    }

    /**
     * /api/v1/{division}/read/logistics/ItemDetailsByID (GET)
     *
     * @return Builder<LogisticsItemDetailsByID>
     */
    public function logisticsItemDetailsByID(string $itemId): Builder
    {
        return $this->client->query(LogisticsItemDetailsByID::class)->withParameters([
            'itemId' => ['guid', $itemId],
        ]);
    }

    /**
     * /api/v1/{division}/read/logistics/ItemExtraField (GET)
     *
     * @return Builder<LogisticsItemExtraField>
     */
    public function logisticsItemExtraField(?string $itemId = null, \DateTimeInterface|string|null $modified = null): Builder
    {
        return $this->client->query(LogisticsItemExtraField::class)->withParameters([
            'itemId' => ['guid', $itemId],
            'modified' => ['datetime', $modified],
        ]);
    }

    /**
     * /api/v1/{division}/read/logistics/SalesItemPrice (GET)
     *
     * @return Builder<LogisticsSalesItemPrice>
     */
    public function logisticsSalesItemPrice(?string $itemId = null, ?float $quantity = null, ?string $unitCode = null, ?string $currencyCode = null, ?string $accountId = null, \DateTimeInterface|string|null $date = null, ?string $employeeId = null, ?string $projectId = null): Builder
    {
        return $this->client->query(LogisticsSalesItemPrice::class)->withParameters([
            'itemId' => ['guid', $itemId],
            'quantity' => ['float', $quantity],
            'unitCode' => ['string', $unitCode],
            'currencyCode' => ['string', $currencyCode],
            'accountId' => ['guid', $accountId],
            'date' => ['datetime', $date],
            'employeeId' => ['guid', $employeeId],
            'projectId' => ['guid', $projectId],
        ]);
    }

    /**
     * /api/v1/{division}/read/logistics/StockPosition (GET)
     *
     * @return Builder<LogisticsStockPosition>
     */
    public function logisticsStockPosition(string $itemId): Builder
    {
        return $this->client->query(LogisticsStockPosition::class)->withParameters([
            'itemId' => ['guid', $itemId],
        ]);
    }

    /**
     * /api/v1/{division}/read/mailbox/DefaultMailbox (GET)
     *
     * @return Builder<MailboxDefaultMailbox>
     */
    public function mailboxDefaultMailbox(): Builder
    {
        return $this->client->query(MailboxDefaultMailbox::class);
    }

    /**
     * /api/v1/{division}/read/mailbox/PreferredMailbox (GET)
     *
     * @return Builder<MailboxPreferredMailbox>
     */
    public function mailboxPreferredMailbox(): Builder
    {
        return $this->client->query(MailboxPreferredMailbox::class);
    }

    /**
     * /api/v1/{division}/read/mailbox/PreferredMailboxForOperation (GET)
     *
     * @return Builder<MailboxPreferredMailboxForOperation>
     */
    public function mailboxPreferredMailboxForOperation(int $operation): Builder
    {
        return $this->client->query(MailboxPreferredMailboxForOperation::class)->withParameters([
            'operation' => ['int', $operation],
        ]);
    }

    /**
     * /api/v1/{division}/read/manufacturing/RecentTimeTransactions (GET)
     *
     * @return Builder<ManufacturingRecentTimeTransaction>
     */
    public function manufacturingRecentTimeTransactions(): Builder
    {
        return $this->client->query(ManufacturingRecentTimeTransaction::class);
    }

    /**
     * /api/v1/{division}/read/manufacturing/ShopOrderRoutingStepPlansAvailableToWork (GET)
     *
     * @return Builder<ManufacturingShopOrderRoutingStepPlansAvailableToWork>
     */
    public function manufacturingShopOrderRoutingStepPlansAvailableToWork(): Builder
    {
        return $this->client->query(ManufacturingShopOrderRoutingStepPlansAvailableToWork::class);
    }

    /**
     * /api/v1/{division}/read/manufacturing/StartedTimedTimeTransactions (GET)
     *
     * @return Builder<ManufacturingStartedTimedTimeTransaction>
     */
    public function manufacturingStartedTimedTimeTransactions(): Builder
    {
        return $this->client->query(ManufacturingStartedTimedTimeTransaction::class);
    }

    /**
     * /api/v1/{division}/read/payroll/EmploymentContractFlexPhasesOnFocusDate (GET)
     *
     * @return Builder<PayrollEmploymentContractFlexPhasesOnFocusDate>
     */
    public function payrollEmploymentContractFlexPhasesOnFocusDate(\DateTimeInterface|string $focusDate): Builder
    {
        return $this->client->query(PayrollEmploymentContractFlexPhasesOnFocusDate::class)->withParameters([
            'focusDate' => ['datetime', $focusDate],
        ]);
    }

    /**
     * /api/v1/{division}/read/payroll/EmploymentEndReasonsOnFocusDate (GET)
     *
     * @return Builder<PayrollEmploymentEndReasonsOnFocusDate>
     */
    public function payrollEmploymentEndReasonsOnFocusDate(\DateTimeInterface|string $focusDate): Builder
    {
        return $this->client->query(PayrollEmploymentEndReasonsOnFocusDate::class)->withParameters([
            'focusDate' => ['datetime', $focusDate],
        ]);
    }

    /**
     * /api/v1/{division}/read/project/CostEntryExpensesByProject (GET)
     *
     * @return Builder<ProjectCostEntryExpensesByProject>
     */
    public function projectCostEntryExpensesByProject(string $projectId): Builder
    {
        return $this->client->query(ProjectCostEntryExpensesByProject::class)->withParameters([
            'projectId' => ['guid', $projectId],
        ]);
    }

    /**
     * /api/v1/{division}/read/project/CostEntryRecentAccounts (GET)
     *
     * @return Builder<ProjectCostEntryRecentAccount>
     */
    public function projectCostEntryRecentAccounts(): Builder
    {
        return $this->client->query(ProjectCostEntryRecentAccount::class);
    }

    /**
     * /api/v1/{division}/read/project/CostEntryRecentAccountsByProject (GET)
     *
     * @return Builder<ProjectCostEntryRecentAccountsByProject>
     */
    public function projectCostEntryRecentAccountsByProject(string $projectId): Builder
    {
        return $this->client->query(ProjectCostEntryRecentAccountsByProject::class)->withParameters([
            'projectId' => ['guid', $projectId],
        ]);
    }

    /**
     * /api/v1/{division}/read/project/CostEntryRecentCostTypes (GET)
     *
     * @return Builder<ProjectCostEntryRecentCostType>
     */
    public function projectCostEntryRecentCostTypes(): Builder
    {
        return $this->client->query(ProjectCostEntryRecentCostType::class);
    }

    /**
     * /api/v1/{division}/read/project/CostEntryRecentCostTypesByProject (GET)
     *
     * @return Builder<ProjectCostEntryRecentCostTypesByProject>
     */
    public function projectCostEntryRecentCostTypesByProject(string $projectId): Builder
    {
        return $this->client->query(ProjectCostEntryRecentCostTypesByProject::class)->withParameters([
            'projectId' => ['guid', $projectId],
        ]);
    }

    /**
     * /api/v1/{division}/read/project/CostEntryRecentExpensesByProject (GET)
     *
     * @return Builder<ProjectCostEntryRecentExpensesByProject>
     */
    public function projectCostEntryRecentExpensesByProject(string $projectId): Builder
    {
        return $this->client->query(ProjectCostEntryRecentExpensesByProject::class)->withParameters([
            'projectId' => ['guid', $projectId],
        ]);
    }

    /**
     * /api/v1/{division}/read/project/CostEntryRecentProjects (GET)
     *
     * @return Builder<ProjectCostEntryRecentProject>
     */
    public function projectCostEntryRecentProjects(): Builder
    {
        return $this->client->query(ProjectCostEntryRecentProject::class);
    }

    /**
     * /api/v1/{division}/read/project/CostTypes (GET)
     *
     * @return Builder<ProjectCostType>
     */
    public function projectCostTypes(): Builder
    {
        return $this->client->query(ProjectCostType::class);
    }

    /**
     * /api/v1/{division}/read/project/CostTypesByDate (GET)
     *
     * @return Builder<ProjectCostTypesByDate>
     */
    public function projectCostTypesByDate(\DateTimeInterface|string $checkDate): Builder
    {
        return $this->client->query(ProjectCostTypesByDate::class)->withParameters([
            'checkDate' => ['datetime', $checkDate],
        ]);
    }

    /**
     * /api/v1/{division}/read/project/CostTypesByProjectAndDate (GET)
     *
     * @return Builder<ProjectCostTypesByProjectAndDate>
     */
    public function projectCostTypesByProjectAndDate(?string $projectId = null, \DateTimeInterface|string|null $checkDate = null): Builder
    {
        return $this->client->query(ProjectCostTypesByProjectAndDate::class)->withParameters([
            'projectId' => ['guid', $projectId],
            'checkDate' => ['datetime', $checkDate],
        ]);
    }

    /**
     * /api/v1/{division}/read/project/CostsByDate (GET)
     *
     * @return Builder<ProjectCostsByDate>
     */
    public function projectCostsByDate(\DateTimeInterface|string $checkDate): Builder
    {
        return $this->client->query(ProjectCostsByDate::class)->withParameters([
            'checkDate' => ['datetime', $checkDate],
        ]);
    }

    /**
     * /api/v1/{division}/read/project/CostsById (GET)
     *
     * @return Builder<ProjectCostsById>
     */
    public function projectCostsById(string $entryId): Builder
    {
        return $this->client->query(ProjectCostsById::class)->withParameters([
            'entryId' => ['guid', $entryId],
        ]);
    }

    /**
     * /api/v1/{division}/read/project/HourCostTypes (GET)
     *
     * @return Builder<ProjectHourCostType>
     */
    public function projectHourCostTypes(): Builder
    {
        return $this->client->query(ProjectHourCostType::class);
    }

    /**
     * /api/v1/{division}/read/project/HourEntryActivitiesByProject (GET)
     *
     * @return Builder<ProjectHourEntryActivitiesByProject>
     */
    public function projectHourEntryActivitiesByProject(string $projectId): Builder
    {
        return $this->client->query(ProjectHourEntryActivitiesByProject::class)->withParameters([
            'projectId' => ['guid', $projectId],
        ]);
    }

    /**
     * /api/v1/{division}/read/project/HourEntryRecentAccounts (GET)
     *
     * @return Builder<ProjectHourEntryRecentAccount>
     */
    public function projectHourEntryRecentAccounts(): Builder
    {
        return $this->client->query(ProjectHourEntryRecentAccount::class);
    }

    /**
     * /api/v1/{division}/read/project/HourEntryRecentAccountsByProject (GET)
     *
     * @return Builder<ProjectHourEntryRecentAccountsByProject>
     */
    public function projectHourEntryRecentAccountsByProject(string $projectId): Builder
    {
        return $this->client->query(ProjectHourEntryRecentAccountsByProject::class)->withParameters([
            'projectId' => ['guid', $projectId],
        ]);
    }

    /**
     * /api/v1/{division}/read/project/HourEntryRecentActivitiesByProject (GET)
     *
     * @return Builder<ProjectHourEntryRecentActivitiesByProject>
     */
    public function projectHourEntryRecentActivitiesByProject(string $projectId): Builder
    {
        return $this->client->query(ProjectHourEntryRecentActivitiesByProject::class)->withParameters([
            'projectId' => ['guid', $projectId],
        ]);
    }

    /**
     * /api/v1/{division}/read/project/HourEntryRecentHourTypes (GET)
     *
     * @return Builder<ProjectHourEntryRecentHourType>
     */
    public function projectHourEntryRecentHourTypes(): Builder
    {
        return $this->client->query(ProjectHourEntryRecentHourType::class);
    }

    /**
     * /api/v1/{division}/read/project/HourEntryRecentHourTypesByProject (GET)
     *
     * @return Builder<ProjectHourEntryRecentHourTypesByProject>
     */
    public function projectHourEntryRecentHourTypesByProject(string $projectId): Builder
    {
        return $this->client->query(ProjectHourEntryRecentHourTypesByProject::class)->withParameters([
            'projectId' => ['guid', $projectId],
        ]);
    }

    /**
     * /api/v1/{division}/read/project/HourEntryRecentProjects (GET)
     *
     * @return Builder<ProjectHourEntryRecentProject>
     */
    public function projectHourEntryRecentProjects(): Builder
    {
        return $this->client->query(ProjectHourEntryRecentProject::class);
    }

    /**
     * /api/v1/{division}/read/project/HourTypes (GET)
     *
     * @return Builder<ProjectHourType>
     */
    public function projectHourTypes(): Builder
    {
        return $this->client->query(ProjectHourType::class);
    }

    /**
     * /api/v1/{division}/read/project/HourTypesByDate (GET)
     *
     * @return Builder<ProjectHourTypesByDate>
     */
    public function projectHourTypesByDate(\DateTimeInterface|string $checkDate): Builder
    {
        return $this->client->query(ProjectHourTypesByDate::class)->withParameters([
            'checkDate' => ['datetime', $checkDate],
        ]);
    }

    /**
     * /api/v1/{division}/read/project/HourTypesByProjectAndDate (GET)
     *
     * @return Builder<ProjectHourTypesByProjectAndDate>
     */
    public function projectHourTypesByProjectAndDate(?string $projectId = null, \DateTimeInterface|string|null $checkDate = null, ?string $employeeId = null): Builder
    {
        return $this->client->query(ProjectHourTypesByProjectAndDate::class)->withParameters([
            'projectId' => ['guid', $projectId],
            'checkDate' => ['datetime', $checkDate],
            'employeeId' => ['guid', $employeeId],
        ]);
    }

    /**
     * /api/v1/{division}/read/project/HoursByDate (GET)
     *
     * @return Builder<ProjectHoursByDate>
     */
    public function projectHoursByDate(\DateTimeInterface|string $checkDate): Builder
    {
        return $this->client->query(ProjectHoursByDate::class)->withParameters([
            'checkDate' => ['datetime', $checkDate],
        ]);
    }

    /**
     * /api/v1/{division}/read/project/HoursById (GET)
     *
     * @return Builder<ProjectHoursById>
     */
    public function projectHoursById(string $entryId): Builder
    {
        return $this->client->query(ProjectHoursById::class)->withParameters([
            'entryId' => ['guid', $entryId],
        ]);
    }

    /**
     * /api/v1/{division}/read/project/RecentCosts (GET)
     *
     * @return Builder<ProjectRecentCost>
     */
    public function projectRecentCosts(): Builder
    {
        return $this->client->query(ProjectRecentCost::class);
    }

    /**
     * /api/v1/{division}/read/project/RecentCostsByNumberOfWeeks (GET)
     *
     * @return Builder<ProjectRecentCostsByNumberOfWeeks>
     */
    public function projectRecentCostsByNumberOfWeeks(int $numberOfWeeks): Builder
    {
        return $this->client->query(ProjectRecentCostsByNumberOfWeeks::class)->withParameters([
            'numberOfWeeks' => ['int', $numberOfWeeks],
        ]);
    }

    /**
     * /api/v1/{division}/read/project/RecentCostsByNumberOfWeeksByDate (GET)
     *
     * @return Builder<ProjectRecentCostsByNumberOfWeeksByDate>
     */
    public function projectRecentCostsByNumberOfWeeksByDate(\DateTimeInterface|string|null $referenceDate = null, ?int $numberOfWeeks = null): Builder
    {
        return $this->client->query(ProjectRecentCostsByNumberOfWeeksByDate::class)->withParameters([
            'referenceDate' => ['datetime', $referenceDate],
            'numberOfWeeks' => ['int', $numberOfWeeks],
        ]);
    }

    /**
     * /api/v1/{division}/read/project/RecentHours (GET)
     *
     * @return Builder<ProjectRecentHour>
     */
    public function projectRecentHours(): Builder
    {
        return $this->client->query(ProjectRecentHour::class);
    }

    /**
     * /api/v1/{division}/read/project/RecentHoursByNumberOfWeeks (GET)
     *
     * @return Builder<ProjectRecentHoursByNumberOfWeeks>
     */
    public function projectRecentHoursByNumberOfWeeks(int $numberOfWeeks): Builder
    {
        return $this->client->query(ProjectRecentHoursByNumberOfWeeks::class)->withParameters([
            'numberOfWeeks' => ['int', $numberOfWeeks],
        ]);
    }

    /**
     * /api/v1/{division}/read/project/RecentHoursByNumberOfWeeksByDate (GET)
     *
     * @return Builder<ProjectRecentHoursByNumberOfWeeksByDate>
     */
    public function projectRecentHoursByNumberOfWeeksByDate(\DateTimeInterface|string|null $referenceDate = null, ?int $numberOfWeeks = null): Builder
    {
        return $this->client->query(ProjectRecentHoursByNumberOfWeeksByDate::class)->withParameters([
            'referenceDate' => ['datetime', $referenceDate],
            'numberOfWeeks' => ['int', $numberOfWeeks],
        ]);
    }

    /**
     * /api/v1/{division}/read/project/TimeAndBillingAccountDetails (GET)
     *
     * @return Builder<ProjectTimeAndBillingAccountDetail>
     */
    public function projectTimeAndBillingAccountDetails(): Builder
    {
        return $this->client->query(ProjectTimeAndBillingAccountDetail::class);
    }

    /**
     * /api/v1/{division}/read/project/TimeAndBillingAccountDetailsByID (GET)
     *
     * @return Builder<ProjectTimeAndBillingAccountDetailsByID>
     */
    public function projectTimeAndBillingAccountDetailsByID(string $accountId): Builder
    {
        return $this->client->query(ProjectTimeAndBillingAccountDetailsByID::class)->withParameters([
            'accountId' => ['guid', $accountId],
        ]);
    }

    /**
     * /api/v1/{division}/read/project/TimeAndBillingActivitiesAndExpenses (GET)
     *
     * @return Builder<ProjectTimeAndBillingActivitiesAndExpense>
     */
    public function projectTimeAndBillingActivitiesAndExpenses(): Builder
    {
        return $this->client->query(ProjectTimeAndBillingActivitiesAndExpense::class);
    }

    /**
     * /api/v1/{division}/read/project/TimeAndBillingEntryAccounts (GET)
     *
     * @return Builder<ProjectTimeAndBillingEntryAccount>
     */
    public function projectTimeAndBillingEntryAccounts(): Builder
    {
        return $this->client->query(ProjectTimeAndBillingEntryAccount::class);
    }

    /**
     * /api/v1/{division}/read/project/TimeAndBillingEntryAccountsByDate (GET)
     *
     * @return Builder<ProjectTimeAndBillingEntryAccountsByDate>
     */
    public function projectTimeAndBillingEntryAccountsByDate(\DateTimeInterface|string $checkDate): Builder
    {
        return $this->client->query(ProjectTimeAndBillingEntryAccountsByDate::class)->withParameters([
            'checkDate' => ['datetime', $checkDate],
        ]);
    }

    /**
     * /api/v1/{division}/read/project/TimeAndBillingEntryAccountsByProjectAndDate (GET)
     *
     * @return Builder<ProjectTimeAndBillingEntryAccountsByProjectAndDate>
     */
    public function projectTimeAndBillingEntryAccountsByProjectAndDate(?string $projectId = null, \DateTimeInterface|string|null $checkDate = null): Builder
    {
        return $this->client->query(ProjectTimeAndBillingEntryAccountsByProjectAndDate::class)->withParameters([
            'projectId' => ['guid', $projectId],
            'checkDate' => ['datetime', $checkDate],
        ]);
    }

    /**
     * /api/v1/{division}/read/project/TimeAndBillingEntryProjects (GET)
     *
     * @return Builder<ProjectTimeAndBillingEntryProject>
     */
    public function projectTimeAndBillingEntryProjects(): Builder
    {
        return $this->client->query(ProjectTimeAndBillingEntryProject::class);
    }

    /**
     * /api/v1/{division}/read/project/TimeAndBillingEntryProjectsByAccountAndDate (GET)
     *
     * @return Builder<ProjectTimeAndBillingEntryProjectsByAccountAndDate>
     */
    public function projectTimeAndBillingEntryProjectsByAccountAndDate(?string $accountId = null, \DateTimeInterface|string|null $checkDate = null): Builder
    {
        return $this->client->query(ProjectTimeAndBillingEntryProjectsByAccountAndDate::class)->withParameters([
            'accountId' => ['guid', $accountId],
            'checkDate' => ['datetime', $checkDate],
        ]);
    }

    /**
     * /api/v1/{division}/read/project/TimeAndBillingEntryProjectsByDate (GET)
     *
     * @return Builder<ProjectTimeAndBillingEntryProjectsByDate>
     */
    public function projectTimeAndBillingEntryProjectsByDate(\DateTimeInterface|string $checkDate): Builder
    {
        return $this->client->query(ProjectTimeAndBillingEntryProjectsByDate::class)->withParameters([
            'checkDate' => ['datetime', $checkDate],
        ]);
    }

    /**
     * /api/v1/{division}/read/project/TimeAndBillingEntryRecentAccounts (GET)
     *
     * @return Builder<ProjectTimeAndBillingEntryRecentAccount>
     */
    public function projectTimeAndBillingEntryRecentAccounts(): Builder
    {
        return $this->client->query(ProjectTimeAndBillingEntryRecentAccount::class);
    }

    /**
     * /api/v1/{division}/read/project/TimeAndBillingEntryRecentActivitiesAndExpenses (GET)
     *
     * @return Builder<ProjectTimeAndBillingEntryRecentActivitiesAndExpense>
     */
    public function projectTimeAndBillingEntryRecentActivitiesAndExpenses(): Builder
    {
        return $this->client->query(ProjectTimeAndBillingEntryRecentActivitiesAndExpense::class);
    }

    /**
     * /api/v1/{division}/read/project/TimeAndBillingEntryRecentHourCostTypes (GET)
     *
     * @return Builder<ProjectTimeAndBillingEntryRecentHourCostType>
     */
    public function projectTimeAndBillingEntryRecentHourCostTypes(): Builder
    {
        return $this->client->query(ProjectTimeAndBillingEntryRecentHourCostType::class);
    }

    /**
     * /api/v1/{division}/read/project/TimeAndBillingEntryRecentProjects (GET)
     *
     * @return Builder<ProjectTimeAndBillingEntryRecentProject>
     */
    public function projectTimeAndBillingEntryRecentProjects(): Builder
    {
        return $this->client->query(ProjectTimeAndBillingEntryRecentProject::class);
    }

    /**
     * /api/v1/{division}/read/project/TimeAndBillingItemDetails (GET)
     *
     * @return Builder<ProjectTimeAndBillingItemDetail>
     */
    public function projectTimeAndBillingItemDetails(): Builder
    {
        return $this->client->query(ProjectTimeAndBillingItemDetail::class);
    }

    /**
     * /api/v1/{division}/read/project/TimeAndBillingItemDetailsByID (GET)
     *
     * @return Builder<ProjectTimeAndBillingItemDetailsByID>
     */
    public function projectTimeAndBillingItemDetailsByID(string $itemId): Builder
    {
        return $this->client->query(ProjectTimeAndBillingItemDetailsByID::class)->withParameters([
            'itemId' => ['guid', $itemId],
        ]);
    }

    /**
     * /api/v1/{division}/read/project/TimeAndBillingProjectDetails (GET)
     *
     * @return Builder<ProjectTimeAndBillingProjectDetail>
     */
    public function projectTimeAndBillingProjectDetails(): Builder
    {
        return $this->client->query(ProjectTimeAndBillingProjectDetail::class);
    }

    /**
     * /api/v1/{division}/read/project/TimeAndBillingProjectDetailsByID (GET)
     *
     * @return Builder<ProjectTimeAndBillingProjectDetailsByID>
     */
    public function projectTimeAndBillingProjectDetailsByID(string $projectId): Builder
    {
        return $this->client->query(ProjectTimeAndBillingProjectDetailsByID::class)->withParameters([
            'projectId' => ['guid', $projectId],
        ]);
    }

    /**
     * /api/v1/{division}/read/project/TimeAndBillingRecentProjects (GET)
     *
     * @return Builder<ProjectTimeAndBillingRecentProject>
     */
    public function projectTimeAndBillingRecentProjects(): Builder
    {
        return $this->client->query(ProjectTimeAndBillingRecentProject::class);
    }

    /**
     * /api/v1/{division}/read/project/ProjectWBSByProject (GET)
     *
     * @return Builder<ProjectWBSByProject>
     */
    public function projectWBSByProject(string $projectId): Builder
    {
        return $this->client->query(ProjectWBSByProject::class)->withParameters([
            'projectId' => ['guid', $projectId],
        ]);
    }

    /**
     * /api/v1/{division}/read/project/ProjectWBSByProjectAndWBS (GET)
     *
     * @return Builder<ProjectWBSByProjectAndWBS>
     */
    public function projectWBSByProjectAndWBS(?string $projectId = null, ?string $projectWBSId = null, ?int $wbsType = null): Builder
    {
        return $this->client->query(ProjectWBSByProjectAndWBS::class)->withParameters([
            'projectId' => ['guid', $projectId],
            'projectWBSId' => ['guid', $projectWBSId],
            'wbsType' => ['int', $wbsType],
        ]);
    }

    /**
     * /api/v1/{division}/read/salesinvoice/InvoiceSalesOrderResult (GET)
     *
     * @return Builder<SalesInvoiceInvoiceSalesOrderResult>
     */
    public function salesInvoiceInvoiceSalesOrderResult(string $processID): Builder
    {
        return $this->client->query(SalesInvoiceInvoiceSalesOrderResult::class)->withParameters([
            'ProcessID' => ['guid', $processID],
        ]);
    }

    /**
     * /api/v1/{division}/read/sync/Sync/SyncTimestamp (GET)
     *
     * @return Builder<SyncTimestamp>
     */
    public function syncTimestamp(\DateTimeInterface|string|null $modified = null, ?string $endPoint = null): Builder
    {
        return $this->client->query(SyncTimestamp::class)->withParameters([
            'modified' => ['datetime', $modified],
            'endPoint' => ['string', $endPoint],
        ]);
    }
}
