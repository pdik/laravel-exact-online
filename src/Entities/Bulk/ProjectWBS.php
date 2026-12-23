<?php

declare(strict_types=1);

namespace Pdik\ExactOnline\Entities\Bulk;

use Carbon\CarbonImmutable;
use Pdik\ExactOnline\Entities\Entity;

/**
 * /api/v1/{division}/bulk/Project/ProjectWBS (GET)
 *
 * @see https://start.exactonline.nl/docs/HlpRestAPIResourcesDetails.aspx?name=BulkProjectProjectWBS
 *
 * @property string|null $ID Primary key
 * @property int|null $AdditionalInvoicing A boolean field to indicated if additional invoice is allowed on this WBS. (Obsolete)
 * @property CarbonImmutable|null $BaselineDate Baseline date of this deliverable
 * @property bool|null $BlockEntry A boolean field to indicated if time and cost entries is blocked
 * @property bool|null $BlockRebilling A boolean field to indicated if rebilling is blocked
 * @property int|null $BudgetOverrunHours BudgetOverrunHours: 10-Allowed, 20-Not Allowed
 * @property int|null $Completed A boolean field to indicated if the project WBS is completed
 * @property float|null $Cost Budget cost of the WBS
 * @property CarbonImmutable|null $Created Date and time the project was created
 * @property string|null $Creator The Guid ID of user that created the project
 * @property string|null $CustomField Custom field endpoint. Provided only for the Exact Online Premium users.
 * @property string|null $DefaultItem Default Item to used for timecost entry
 * @property int|null $DefaultItemIsMandatory To indicated if only default item is allowed
 * @property string|null $Description Description of the project WBS
 * @property int|null $Division Division code
 * @property CarbonImmutable|null $EndDate EndDate of the WBS. If it is a deliverable then EndDate is the lastest EndDate of its children
 * @property float|null $Hours Budget quantity of the WBS
 * @property int|null $InvoiceMethod The invoice method of the WBS. For activity: null = According to parent, 2 = Fixed price, 3 = Time and Material, 4 = Non billable, 5 = Prepa...
 * @property int|null $IsBaseline A boolean field to indicated if this is a baseline
 * @property int|null $Milestone A boolean field to indicated if this is a milestone
 * @property CarbonImmutable|null $Modified Last modified date and time
 * @property string|null $Modifier The Guid ID of the user that modified the records
 * @property string|null $Notes For additional information about wbs
 * @property string|null $Parent ID of the parent WBS
 * @property string|null $Project ID of the project that linked to WBS
 * @property string|null $ProjectTerm ID of the invoice term that linked to the WBS
 * @property float|null $PurchaseMarkupPercentage Markup percentage
 * @property float|null $PurchasePrice Purchase price of the item. Only for expense
 * @property float|null $Quantity Quantity of the WBS. Only for expense
 * @property float|null $Revenue Revenue of the WBS
 * @property int|null $SequenceNumber Sequence Number
 * @property CarbonImmutable|null $StartDate Startdate of the WBS. If it is a deliverable then StartDate is the earliest StartDate of its children
 * @property string|null $Supplier Supplier of the item. Only for expense
 * @property float|null $TimeQuantityToAlert Alert when exceeding this time quantity
 * @property int|null $Type The type of project WBS. E.g: 1 = Deliverable, 2 = Activity, 3 = Expense
 */
class ProjectWBS extends Entity
{
    public const string PATH = 'bulk/Project/ProjectWBS';

    public const array METHODS = ['GET'];

    public const ?string SCOPE = 'projects-projects';

    public const array TYPES = [
        'ID' => 'guid',
        'AdditionalInvoicing' => 'int',
        'BaselineDate' => 'datetime',
        'BlockEntry' => 'bool',
        'BlockRebilling' => 'bool',
        'BudgetOverrunHours' => 'int',
        'Completed' => 'int',
        'Cost' => 'float',
        'Created' => 'datetime',
        'Creator' => 'guid',
        'CustomField' => 'string',
        'DefaultItem' => 'guid',
        'DefaultItemIsMandatory' => 'int',
        'Description' => 'string',
        'Division' => 'int',
        'EndDate' => 'datetime',
        'Hours' => 'float',
        'InvoiceMethod' => 'int',
        'IsBaseline' => 'int',
        'Milestone' => 'int',
        'Modified' => 'datetime',
        'Modifier' => 'guid',
        'Notes' => 'string',
        'Parent' => 'guid',
        'Project' => 'guid',
        'ProjectTerm' => 'guid',
        'PurchaseMarkupPercentage' => 'float',
        'PurchasePrice' => 'float',
        'Quantity' => 'float',
        'Revenue' => 'float',
        'SequenceNumber' => 'int',
        'StartDate' => 'datetime',
        'Supplier' => 'guid',
        'TimeQuantityToAlert' => 'float',
        'Type' => 'int',
    ];

    public const ?array FILTERABLE = [
        'ID',
        'DefaultItem',
        'Modified',
        'Parent',
        'Project',
        'ProjectTerm',
        'Type',
    ];
}
