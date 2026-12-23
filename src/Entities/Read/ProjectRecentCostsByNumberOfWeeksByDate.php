<?php

declare(strict_types=1);

namespace Pdik\ExactOnline\Entities\Read;

use Carbon\CarbonImmutable;
use Pdik\ExactOnline\Entities\Entity;

/**
 * /api/v1/{division}/read/project/RecentCostsByNumberOfWeeksByDate (GET)
 *
 * @see https://start.exactonline.nl/docs/HlpRestAPIResourcesDetails.aspx?name=ReadProjectRecentCostsByNumberOfWeeksByDate
 *
 * @property int|null $Id Primary key
 * @property string|null $AccountCode Code of account linked to the project that hours are being entered to
 * @property string|null $AccountId ID of account linked to the project that hours are being entered to
 * @property string|null $AccountName Name of account linked to the project that hours are being entered to
 * @property float|null $AmountApproved The total amount of (Quantity * Sales price of cost item) that has been approved
 * @property float|null $AmountDraft The total amount of (Quantity * Sales price of cost item) that has been saved as draft
 * @property float|null $AmountRejected The total amount of (Quantity * Sales price of cost item) that has been rejected
 * @property float|null $AmountSubmitted The total amount of (Quantity * Sales price of cost item) that has been submitted
 * @property string|null $CurrencyCode Code of sales currency which is used in the cost item
 * @property CarbonImmutable|null $Date Date of entry
 * @property string|null $EntryId Entry ID of record
 * @property string|null $Expense The ID of the Expense that is linked to the project
 * @property string|null $ExpenseDescription The description of the Expense that is linked to the project
 * @property string|null $ItemCode Code of the item used for cost entry
 * @property string|null $ItemDescription Description of the item used for cost entry
 * @property string|null $ItemId ID of the item used for cost entry
 * @property string|null $Notes Notes entered regarding the information of the cost entered
 * @property string|null $ProjectCode Code of project that the costs are entered on
 * @property string|null $ProjectDescription Description of project that the costs are entered on
 * @property string|null $ProjectId ID of project that the costs are entered on
 * @property float|null $QuantityApproved Quantity of items that is used in cost entry that are approved
 * @property float|null $QuantityDraft Quantity of items that is used in cost entry that are saved as draft
 * @property float|null $QuantityRejected Quantity of items that is used in cost entry that are rejected
 * @property float|null $QuantitySubmitted Quantity of items that is used in cost entry that are submitted
 * @property int|null $WeekNumber The week number that the cost entries have been entered on
 */
class ProjectRecentCostsByNumberOfWeeksByDate extends Entity
{
    public const string PATH = 'read/project/RecentCostsByNumberOfWeeksByDate';

    public const array METHODS = ['GET'];

    public const array KEY = ['Id'];

    public const ?string SCOPE = 'projects-billing';

    public const array TYPES = [
        'Id' => 'int',
        'AccountCode' => 'string',
        'AccountId' => 'guid',
        'AccountName' => 'string',
        'AmountApproved' => 'float',
        'AmountDraft' => 'float',
        'AmountRejected' => 'float',
        'AmountSubmitted' => 'float',
        'CurrencyCode' => 'string',
        'Date' => 'datetime',
        'EntryId' => 'guid',
        'Expense' => 'guid',
        'ExpenseDescription' => 'string',
        'ItemCode' => 'string',
        'ItemDescription' => 'string',
        'ItemId' => 'guid',
        'Notes' => 'string',
        'ProjectCode' => 'string',
        'ProjectDescription' => 'string',
        'ProjectId' => 'guid',
        'QuantityApproved' => 'float',
        'QuantityDraft' => 'float',
        'QuantityRejected' => 'float',
        'QuantitySubmitted' => 'float',
        'WeekNumber' => 'int',
    ];
}
