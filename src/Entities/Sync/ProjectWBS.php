<?php

declare(strict_types=1);

namespace Pdik\ExactOnline\Entities\Sync;

use Carbon\CarbonImmutable;
use Pdik\ExactOnline\Entities\Entity;

/**
 * /api/v1/{division}/sync/Project/ProjectWBS (GET)
 *
 * @see https://start.exactonline.nl/docs/HlpRestAPIResourcesDetails.aspx?name=SyncProjectProjectWBS
 *
 * @property int|null $Timestamp Timestamp
 * @property int|null $BlockEntry A boolean field to indicated if time and cost entries is blocked
 * @property int|null $BlockRebilling A boolean field to indicated if rebilling is blocked. Only for expense
 * @property float|null $BudgetedCost Budget cost of the WBS activity and expense
 * @property float|null $BudgetedHours Budget hours of the WBS. Only for activity
 * @property float|null $BudgetedQuantity Budget quantity of the WBS. Only for expense
 * @property float|null $BudgetedRevenue Revenue of the WBS. Only for activity and expense
 * @property int|null $BudgetOverrunHours BudgetOverrunHours: 10-Allowed, 20-Not Allowed. Only for activity
 * @property int|null $Completed A boolean field to indicated if the project WBS deliverable is completed.
 * @property CarbonImmutable|null $Created The date and time when the WBS was created
 * @property string|null $Creator The ID of the user that created the WBS
 * @property string|null $CreatorFullName The full name of the user that created the WBS
 * @property string|null $CustomField Custom field endpoint. Provided only for the Exact Online Premium users.
 * @property string|null $DefaultItem Default item to used for timecost entry
 * @property int|null $DefaultItemIsMandatory To indicated if only default item is allowed. Only for activity
 * @property string|null $Description Description of the project WBS
 * @property int|null $Division Division code
 * @property CarbonImmutable|null $EndDate EndDate of the WBS. If it is a deliverable then EndDate is the lastest EndDate of its children
 * @property string|null $ID Primary key
 * @property CarbonImmutable|null $InvoiceDate The invoice date of the WBS when invoice term is generated
 * @property int|null $InvoiceMethod The invoice method of the WBS. For activity: null = According to parent, 2 = Fixed price, 3 = Time and Material, 4 = Non billable, 5 = Prepa...
 * @property int|null $InvoiceSeparately To indicated if additional invoice is allowed on this WBS. Additional invoice can only be set when the project type is fixed price or prepai...
 * @property float|null $MarkupPercentage Markup percentage for WBS expense
 * @property int|null $Milestone To indicated if this is a milestone for WBS deliverable
 * @property CarbonImmutable|null $Modified Last modified date and time
 * @property string|null $Modifier The Guid ID of the user that modified the records
 * @property string|null $ModifierFullName The full name of the user that modified the WBS
 * @property string|null $Notes For additional information about wbs
 * @property string|null $PartOf ID of the parent WBS
 * @property string|null $PartOfDescription Description of part of
 * @property string|null $Project ID of the project that linked to WBS
 * @property string|null $ProjectDescription Description of the project that linked to WBS
 * @property string|null $ProjectTerm ID of invoice term that linked to the WBS deliverable. Invoice term can only be linked when the project is using billing milestones and the...
 * @property string|null $ProjectTermDescription Description of invoice term that linked to the WBS deliverable
 * @property float|null $PurchasePrice Purchase price of the item. Only for expense
 * @property int|null $SequenceNumber Sequence number of the WBS. Last sequence will be selected if not specified
 * @property CarbonImmutable|null $StartDate Startdate of the WBS. If it is a deliverable then StartDate is the earliest StartDate of its children
 * @property string|null $Supplier Supplier of the item. Only for expense
 * @property float|null $TimeQuantityToAlert Alert when exceeding this time quantity for WBS activity
 * @property int|null $Type The type of project WBS. E.g: 1 = Deliverable, 2 = Activity, 3 = Expense
 */
class ProjectWBS extends Entity
{
    public const string PATH = 'sync/Project/ProjectWBS';

    public const array METHODS = ['GET'];

    public const array KEY = ['Timestamp'];

    public const ?string SCOPE = 'projects-projects';

    public const array TYPES = [
        'Timestamp' => 'int64',
        'BlockEntry' => 'int',
        'BlockRebilling' => 'int',
        'BudgetedCost' => 'float',
        'BudgetedHours' => 'float',
        'BudgetedQuantity' => 'float',
        'BudgetedRevenue' => 'float',
        'BudgetOverrunHours' => 'int',
        'Completed' => 'int',
        'Created' => 'datetime',
        'Creator' => 'guid',
        'CreatorFullName' => 'string',
        'CustomField' => 'string',
        'DefaultItem' => 'guid',
        'DefaultItemIsMandatory' => 'int',
        'Description' => 'string',
        'Division' => 'int',
        'EndDate' => 'datetime',
        'ID' => 'guid',
        'InvoiceDate' => 'datetime',
        'InvoiceMethod' => 'int',
        'InvoiceSeparately' => 'int',
        'MarkupPercentage' => 'float',
        'Milestone' => 'int',
        'Modified' => 'datetime',
        'Modifier' => 'guid',
        'ModifierFullName' => 'string',
        'Notes' => 'string',
        'PartOf' => 'guid',
        'PartOfDescription' => 'string',
        'Project' => 'guid',
        'ProjectDescription' => 'string',
        'ProjectTerm' => 'guid',
        'ProjectTermDescription' => 'string',
        'PurchasePrice' => 'float',
        'SequenceNumber' => 'int',
        'StartDate' => 'datetime',
        'Supplier' => 'guid',
        'TimeQuantityToAlert' => 'float',
        'Type' => 'int',
    ];
}
