<?php

declare(strict_types=1);

namespace Pdik\ExactOnline\Entities\Sync;

use Carbon\CarbonImmutable;
use Pdik\ExactOnline\Entities\Entity;

/**
 * /api/v1/{division}/sync/Project/Projects (GET)
 *
 * @see https://start.exactonline.nl/docs/HlpRestAPIResourcesDetails.aspx?name=SyncProjectProjects
 *
 * @property int|null $Timestamp Timestamp
 * @property string|null $Account The account for this project
 * @property string|null $AccountCode Code of Account
 * @property string|null $AccountContact Contact person of Account
 * @property string|null $AccountName Name of Account
 * @property bool|null $AllowAdditionalInvoicing Indicates if additional invoice is allowed for project
 * @property bool|null $AllowMemberEntryOnly Allow only member to create time or cost entry
 * @property bool|null $BlockEntry Block time and cost entries
 * @property bool|null $BlockInvoicing Block invoicing
 * @property bool|null $BlockPlanning Block planning and reservations
 * @property bool|null $BlockPurchasing Block purchasing
 * @property bool|null $BlockRebilling Block rebilling
 * @property float|null $BudgetedAmount Budgeted amount of sales in the default currency of the company
 * @property float|null $BudgetedCosts Budgeted amount of costs in the default currency of the company
 * @property float|null $BudgetedRevenue Budgeted amount of revenue in the default currency of the company
 * @property int|null $BudgetOverrunHours BudgetOverrunHours: 10-Allowed, 20-Not Allowed
 * @property int|null $BudgetType Budget type
 * @property string|null $BudgetTypeDescription Budget type description
 * @property string|null $Classification Used only for PSA to link a project classification to the project
 * @property string|null $ClassificationDescription Description of Classification
 * @property string|null $Code Code
 * @property float|null $CostsAmountFC Used only for PSA to store the budgetted costs of a project (except for project type Campaign and Non-billable). Positive quantities only
 * @property CarbonImmutable|null $Created Creation date
 * @property string|null $Creator User ID of creator
 * @property string|null $CreatorFullName Name of creator
 * @property string|null $CustomerPOnumber Used only for PSA to store the customer's PO number
 * @property string|null $CustomField Custom field endpoint. Provided only for the Exact Online Premium users.
 * @property string|null $Description Description of the project
 * @property int|null $Division Division code
 * @property string|null $DivisionName Name of Division
 * @property bool|null $EnableWorkInProgress Work in progress: To be invoiced
 * @property CarbonImmutable|null $EndDate End date of the project. In combination with the start date the status is determined
 * @property string|null $FixedPriceItem Item used for fixed price invoicing. To be defined per project. If empty the functionality relies on the setting
 * @property string|null $FixedPriceItemDescription Description of FixedPriceItem
 * @property bool|null $HasWBSLines Indicates if whether the Project has WBS
 * @property string|null $ID Primary key
 * @property int|null $IncludeInvoiceSpecification Include invoice specification. E.g: 1 = Based on account, 2 = Always, 3 = Never
 * @property bool|null $IncludeSpecificationInInvoicePdf Indicates whether to include invoice specification in invoice PDF
 * @property string|null $InternalNotes Internal notes not to be printed in invoice
 * @property string|null $InvoiceAddress Invoice address
 * @property bool|null $InvoiceAsQuoted Indicates whether the project is invoice as quoted
 * @property string|null $InvoiceDescription Description for generate project invoice
 * @property int|null $IsWBSRequiredForEntry Indicates whether the project WBS is required for time and cost entry E.g: 0 = Based on company setting, 1 = Yes, 2 = No
 * @property string|null $Manager Responsible person for this project
 * @property string|null $ManagerFullname Name of Manager
 * @property float|null $MarkupPercentage Purchase markup percentage
 * @property CarbonImmutable|null $Modified Last modified date
 * @property string|null $Modifier User ID of modifier
 * @property string|null $ModifierFullName Name of modifier
 * @property string|null $Notes For additional information about projects
 * @property string|null $PaymentCondition Payment condition code for this project
 * @property string|null $PrepaidItem Used only for PSA. This item is used for prepaid invoicing. If left empty, the functionality relies on a setting
 * @property string|null $PrepaidItemDescription Description of PrepaidItem
 * @property int|null $PrepaidType PrepaidType: 1-Retainer, 2-Hour type bundle
 * @property string|null $PrepaidTypeDescription Description of PrepaidType
 * @property float|null $SalesTimeQuantity Budgeted time. Total number of hours estimated for the fixed price project
 * @property string|null $SourceQuotation Source quotation
 * @property CarbonImmutable|null $StartDate Start date of a project. In combination with the end date the status is determined
 * @property float|null $TimeQuantityToAlert Alert when exceeding (Hours)
 * @property int|null $Type Reference to ProjectTypes. E.g: 1 = Campaign , 2 = Fixed Price, 3 = Time and Material, 4 = Non billable, 5 = Prepaid
 * @property string|null $TypeDescription Description of Type
 * @property bool|null $UseBillingMilestones Indicates whether the Project is using billing milestones
 */
class Project extends Entity
{
    public const string PATH = 'sync/Project/Projects';

    public const array METHODS = ['GET'];

    public const array KEY = ['Timestamp'];

    public const ?string SCOPE = 'projects-projects';

    public const array TYPES = [
        'Timestamp' => 'int64',
        'Account' => 'guid',
        'AccountCode' => 'string',
        'AccountContact' => 'guid',
        'AccountName' => 'string',
        'AllowAdditionalInvoicing' => 'bool',
        'AllowMemberEntryOnly' => 'bool',
        'BlockEntry' => 'bool',
        'BlockInvoicing' => 'bool',
        'BlockPlanning' => 'bool',
        'BlockPurchasing' => 'bool',
        'BlockRebilling' => 'bool',
        'BudgetedAmount' => 'float',
        'BudgetedCosts' => 'float',
        'BudgetedRevenue' => 'float',
        'BudgetOverrunHours' => 'int',
        'BudgetType' => 'int',
        'BudgetTypeDescription' => 'string',
        'Classification' => 'guid',
        'ClassificationDescription' => 'string',
        'Code' => 'string',
        'CostsAmountFC' => 'float',
        'Created' => 'datetime',
        'Creator' => 'guid',
        'CreatorFullName' => 'string',
        'CustomerPOnumber' => 'string',
        'CustomField' => 'string',
        'Description' => 'string',
        'Division' => 'int',
        'DivisionName' => 'string',
        'EnableWorkInProgress' => 'bool',
        'EndDate' => 'datetime',
        'FixedPriceItem' => 'guid',
        'FixedPriceItemDescription' => 'string',
        'HasWBSLines' => 'bool',
        'ID' => 'guid',
        'IncludeInvoiceSpecification' => 'int',
        'IncludeSpecificationInInvoicePdf' => 'bool',
        'InternalNotes' => 'string',
        'InvoiceAddress' => 'guid',
        'InvoiceAsQuoted' => 'bool',
        'InvoiceDescription' => 'string',
        'IsWBSRequiredForEntry' => 'int',
        'Manager' => 'guid',
        'ManagerFullname' => 'string',
        'MarkupPercentage' => 'float',
        'Modified' => 'datetime',
        'Modifier' => 'guid',
        'ModifierFullName' => 'string',
        'Notes' => 'string',
        'PaymentCondition' => 'string',
        'PrepaidItem' => 'guid',
        'PrepaidItemDescription' => 'string',
        'PrepaidType' => 'int',
        'PrepaidTypeDescription' => 'string',
        'SalesTimeQuantity' => 'float',
        'SourceQuotation' => 'guid',
        'StartDate' => 'datetime',
        'TimeQuantityToAlert' => 'float',
        'Type' => 'int',
        'TypeDescription' => 'string',
        'UseBillingMilestones' => 'bool',
    ];
}
