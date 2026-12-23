<?php

declare(strict_types=1);

namespace Pdik\ExactOnline\Entities\Budget;

use Carbon\CarbonImmutable;
use Pdik\ExactOnline\Entities\Entity;

/**
 * /api/v1/{division}/budget/Budgets (GET)
 *
 * @see https://start.exactonline.nl/docs/HlpRestAPIResourcesDetails.aspx?name=BudgetBudgets
 *
 * @property string|null $ID Primary key
 * @property float|null $AmountDC Budget amount (always in the default currency of the company)
 * @property string|null $BudgetScenario Budget scenario
 * @property string|null $BudgetScenarioCode Code of BudgetScenario
 * @property string|null $BudgetScenarioDescription Description of BudgetScenario
 * @property string|null $Costcenter Used for cost center-specific budgets - NULL otherwise
 * @property string|null $CostcenterDescription Description of Costcenter
 * @property string|null $Costunit Used for cost unit-specific budgets - NULL otherwise
 * @property string|null $CostunitDescription Description of Costunit
 * @property CarbonImmutable|null $Created Creation date
 * @property string|null $Creator User ID of creator
 * @property string|null $CreatorFullName Name of creator
 * @property int|null $Division Division code
 * @property string|null $GLAccount G/L account
 * @property string|null $GLAccountCode Code of GLAccount
 * @property string|null $GLAccountDescription Description of GLAccount
 * @property int|null $HID Numerical ID. Never displayed to the user, but it may have its use for performance reasons
 * @property string|null $Item Used for item-specific budgets - NULL otherwise
 * @property string|null $ItemCode Code of Item
 * @property string|null $ItemDescription Description of Item
 * @property CarbonImmutable|null $Modified Last modified date
 * @property string|null $Modifier User ID of modifier
 * @property string|null $ModifierFullName Name of modifier
 * @property int|null $ReportingPeriod Period (combined with financial year)
 * @property int|null $ReportingYear Financial year
 */
class Budget extends Entity
{
    public const string PATH = 'budget/Budgets';

    public const array METHODS = ['GET'];

    public const ?string SCOPE = 'financial-budgets';

    public const array TYPES = [
        'ID' => 'guid',
        'AmountDC' => 'float',
        'BudgetScenario' => 'guid',
        'BudgetScenarioCode' => 'string',
        'BudgetScenarioDescription' => 'string',
        'Costcenter' => 'string',
        'CostcenterDescription' => 'string',
        'Costunit' => 'string',
        'CostunitDescription' => 'string',
        'Created' => 'datetime',
        'Creator' => 'guid',
        'CreatorFullName' => 'string',
        'Division' => 'int',
        'GLAccount' => 'guid',
        'GLAccountCode' => 'string',
        'GLAccountDescription' => 'string',
        'HID' => 'int64',
        'Item' => 'guid',
        'ItemCode' => 'string',
        'ItemDescription' => 'string',
        'Modified' => 'datetime',
        'Modifier' => 'guid',
        'ModifierFullName' => 'string',
        'ReportingPeriod' => 'int',
        'ReportingYear' => 'int',
    ];
}
