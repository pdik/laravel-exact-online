<?php

declare(strict_types=1);

namespace Pdik\ExactOnline\Entities\Project;

use Carbon\CarbonImmutable;
use Pdik\ExactOnline\Entities\Entity;

/**
 * /api/v1/{division}/project/WBSActivities (GET, POST, PUT, DELETE)
 *
 * @see https://start.exactonline.nl/docs/HlpRestAPIResourcesDetails.aspx?name=ProjectWBSActivities
 *
 * @property string|null $ID Primary key
 * @property bool|null $AutoCreateInvoiceTerm To indicated auto create invoice term when invoice method is Fixed price
 * @property bool|null $BlockEntry To indicated if time and cost entries is blocked
 * @property float|null $BudgetedCost Budget cost of the WBS activity
 * @property float|null $BudgetedHours Budget hours of the WBS
 * @property float|null $BudgetedRevenue Revenue of the WBS activity
 * @property int|null $BudgetOverrunHours BudgetOverrunHours: 10-Allowed, 20-Not Allowed
 * @property bool|null $Completed To indicated if the WBS activity is completed
 * @property CarbonImmutable|null $Created The date and time when the WBS activity was created
 * @property string|null $Creator The ID of the user that created the WBS activity
 * @property string|null $CreatorFullName The full name of the user that created the WBS activity
 * @property string|null $CustomField Custom field endpoint. Provided only for the Exact Online Premium users.
 * @property string|null $DefaultItem Default Item to used for time entry
 * @property bool|null $DefaultItemIsMandatory To indicated if only default item is allowed
 * @property string|null $Description Description of the WBS activity
 * @property int|null $Division Division code
 * @property CarbonImmutable|null $EndDate End date of the WBS activity
 * @property CarbonImmutable|null $InvoiceDate The invoice date of the WBS when auto create invoice term
 * @property int|null $InvoiceMethod The invoice method of the WBS. E.g: 2 = Fixed price, 3 = Time and Material, 4 = Non billable, 5 = Prepaid
 * @property bool|null $InvoiceSeparately To indicated if additional invoice is allowed on this WBS expense. Additional invoice can only be set when the project type is fixed price o...
 * @property string|null $InvoiceTerm ID of the invoice term that linked to the WBS
 * @property CarbonImmutable|null $Modified The date when the WBS activity was modified
 * @property string|null $Modifier The ID of the user that modified the WBS activity
 * @property string|null $ModifierFullName The full name of the user that modified the WBS activity
 * @property string|null $Notes For additional information
 * @property string|null $PartOf ID of the WBS activity part of
 * @property string|null $PartOfDescription Description of part of
 * @property string|null $Project ID of the project that linked to WBS activity
 * @property string|null $ProjectDescription Project description that is linked to WBS activity
 * @property bool|null $ReleaseInvoiceTerm Action to release the invoice term. You can only release a WBS activity's invoice term once and it cannot be undo
 * @property CarbonImmutable|null $ReleaseInvoiceTermDate Release invoice term date. The linked invoice term date can be updated by using this property. The update will only happen when releasing a...
 * @property int|null $SequenceNumber Sequence number of the WBS activity. Last sequence will be selected if not specified
 * @property CarbonImmutable|null $StartDate Start date of the WBS activity
 * @property float|null $TimeQuantityToAlert Alert when exceeding this time quantity
 */
class WBSActivity extends Entity
{
    public const string PATH = 'project/WBSActivities';

    public const array METHODS = ['GET', 'POST', 'PUT', 'DELETE'];

    public const ?string SCOPE = 'projects-projects';

    public const array TYPES = [
        'ID' => 'guid',
        'AutoCreateInvoiceTerm' => 'bool',
        'BlockEntry' => 'bool',
        'BudgetedCost' => 'float',
        'BudgetedHours' => 'float',
        'BudgetedRevenue' => 'float',
        'BudgetOverrunHours' => 'int',
        'Completed' => 'bool',
        'Created' => 'datetime',
        'Creator' => 'guid',
        'CreatorFullName' => 'string',
        'CustomField' => 'string',
        'DefaultItem' => 'guid',
        'DefaultItemIsMandatory' => 'bool',
        'Description' => 'string',
        'Division' => 'int',
        'EndDate' => 'datetime',
        'InvoiceDate' => 'datetime',
        'InvoiceMethod' => 'int',
        'InvoiceSeparately' => 'bool',
        'InvoiceTerm' => 'guid',
        'Modified' => 'datetime',
        'Modifier' => 'guid',
        'ModifierFullName' => 'string',
        'Notes' => 'string',
        'PartOf' => 'guid',
        'PartOfDescription' => 'string',
        'Project' => 'guid',
        'ProjectDescription' => 'string',
        'ReleaseInvoiceTerm' => 'bool',
        'ReleaseInvoiceTermDate' => 'datetime',
        'SequenceNumber' => 'int',
        'StartDate' => 'datetime',
        'TimeQuantityToAlert' => 'float',
    ];

    public const array REQUIRED = [
        'Description',
        'Project',
    ];

    public const array READ_ONLY = [
        'Created',
        'Creator',
        'CreatorFullName',
        'CustomField',
        'Division',
        'InvoiceTerm',
        'Modified',
        'Modifier',
        'ModifierFullName',
        'PartOfDescription',
        'ProjectDescription',
    ];

    public const array CREATE_ONLY = [
        'ID',
    ];
}
