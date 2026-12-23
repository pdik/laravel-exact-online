<?php

declare(strict_types=1);

namespace Pdik\ExactOnline\Entities\Project;

use Carbon\CarbonImmutable;
use Pdik\ExactOnline\Entities\Entity;

/**
 * /api/v1/{division}/project/WBSExpenses (GET, POST, PUT, DELETE)
 *
 * @see https://start.exactonline.nl/docs/HlpRestAPIResourcesDetails.aspx?name=ProjectWBSExpenses
 *
 * @property string|null $ID Primary key
 * @property bool|null $AutoCreateInvoiceTerm To indicated auto create invoice term when invoice method is Fixed
 * @property bool|null $BlockEntry To indicated if cost entries is blocked
 * @property bool|null $BlockRebilling To indicated if rebilling is blocked
 * @property float|null $BudgetedCost Budget cost of the WBS expense
 * @property float|null $BudgetedRevenue Revenue of the WBS expense
 * @property bool|null $Completed To indicated if the WBS expense is completed
 * @property CarbonImmutable|null $Created The date and time when the WBS expense was created
 * @property string|null $Creator The ID of the user that created the WBS expense
 * @property string|null $CreatorFullName The full name of the user that created the WBS expense
 * @property string|null $CustomField Custom field endpoint. Provided only for the Exact Online Premium users.
 * @property string|null $Description Description of the WBS expense
 * @property int|null $Division Division code
 * @property CarbonImmutable|null $EndDate End date of the WBS expense
 * @property CarbonImmutable|null $InvoiceDate The invoice term date of the WBS when set to fixed billing
 * @property int|null $InvoiceMethod The invoice method of the WBS. E.g: 6 = Fixed, 7 = Rebill, 8 = Non re-billable
 * @property bool|null $InvoiceSeparately To indicated if additional invoice is allowed on this WBS expense. Additional invoice can only be set when the project type is fixed price o...
 * @property string|null $InvoiceTerm ID of the invoice term that linked to the WBS
 * @property string|null $Item Item to used for cost entry
 * @property float|null $MarkupPercentage Markup percentage
 * @property CarbonImmutable|null $Modified The date when the WBS expense was modified
 * @property string|null $Modifier The ID of the user that modified the WBS expense
 * @property string|null $ModifierFullName The full name of the user that modified the WBS expense
 * @property string|null $Notes For additional information
 * @property string|null $PartOf ID of the WBS expense part of
 * @property string|null $PartOfDescription Description of part of
 * @property string|null $Project ID of the project that linked to WBS expense
 * @property string|null $ProjectDescription Project description that is linked to WBS expense
 * @property float|null $PurchasePrice Purchase price of the item
 * @property float|null $Quantity Quantity of the WBS
 * @property bool|null $ReleaseInvoiceTerm Action to release the invoice term. You can only release a WBS expense's invoice term once and it cannot be undo
 * @property CarbonImmutable|null $ReleaseInvoiceTermDate Release invoice term date. The linked invoice term date can be updated by using this property. The update will only happen when releasing a...
 * @property int|null $SequenceNumber Sequence number of the WBS deliverable. Last sequence will be selected if not specified
 * @property CarbonImmutable|null $StartDate Start date of the WBS expense
 * @property string|null $Supplier Supplier of the item
 */
class WBSExpense extends Entity
{
    public const string PATH = 'project/WBSExpenses';

    public const array METHODS = ['GET', 'POST', 'PUT', 'DELETE'];

    public const ?string SCOPE = 'projects-projects';

    public const array TYPES = [
        'ID' => 'guid',
        'AutoCreateInvoiceTerm' => 'bool',
        'BlockEntry' => 'bool',
        'BlockRebilling' => 'bool',
        'BudgetedCost' => 'float',
        'BudgetedRevenue' => 'float',
        'Completed' => 'bool',
        'Created' => 'datetime',
        'Creator' => 'guid',
        'CreatorFullName' => 'string',
        'CustomField' => 'string',
        'Description' => 'string',
        'Division' => 'int',
        'EndDate' => 'datetime',
        'InvoiceDate' => 'datetime',
        'InvoiceMethod' => 'int',
        'InvoiceSeparately' => 'bool',
        'InvoiceTerm' => 'guid',
        'Item' => 'guid',
        'MarkupPercentage' => 'float',
        'Modified' => 'datetime',
        'Modifier' => 'guid',
        'ModifierFullName' => 'string',
        'Notes' => 'string',
        'PartOf' => 'guid',
        'PartOfDescription' => 'string',
        'Project' => 'guid',
        'ProjectDescription' => 'string',
        'PurchasePrice' => 'float',
        'Quantity' => 'float',
        'ReleaseInvoiceTerm' => 'bool',
        'ReleaseInvoiceTermDate' => 'datetime',
        'SequenceNumber' => 'int',
        'StartDate' => 'datetime',
        'Supplier' => 'guid',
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
