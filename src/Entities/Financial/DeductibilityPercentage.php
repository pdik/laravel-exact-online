<?php

declare(strict_types=1);

namespace Pdik\ExactOnline\Entities\Financial;

use Carbon\CarbonImmutable;
use Pdik\ExactOnline\Entities\Entity;

/**
 * /api/v1/{division}/financial/DeductibilityPercentages (GET)
 *
 * @see https://start.exactonline.nl/docs/HlpRestAPIResourcesDetails.aspx?name=FinancialDeductibilityPercentages
 *
 * @property string|null $ID Primary key
 * @property CarbonImmutable|null $Created Creation date
 * @property string|null $Creator User ID of creator
 * @property string|null $CreatorFullName Name of creator
 * @property int|null $Division Division code
 * @property CarbonImmutable|null $EndDate End date of the date range during which this percentage is valid
 * @property float|null $ExpenseNonDeductiblePercentage Expenses on this G/L account can not be used to reduce the incomes
 * @property string|null $GLAccount G/L account ID
 * @property int|null $LineNumber Line number
 * @property CarbonImmutable|null $Modified Last modified date
 * @property string|null $Modifier User ID of modifier
 * @property string|null $ModifierFullName Name of modifier
 * @property float|null $PrivateUsePercentage Specify the percentage of the cost that should be re-invoiced to the owner of the company as private use of the costs
 * @property CarbonImmutable|null $StartDate Start date of the date range during which this percentage is valid
 * @property float|null $VATNonDeductiblePercentage If not the full amount of the VAT is deductible, you can indicate a percentage for the non deductible part. This is used during the entry of...
 */
class DeductibilityPercentage extends Entity
{
    public const string PATH = 'financial/DeductibilityPercentages';

    public const array METHODS = ['GET'];

    public const ?string SCOPE = 'financial-generalledgers';

    public const array TYPES = [
        'ID' => 'guid',
        'Created' => 'datetime',
        'Creator' => 'guid',
        'CreatorFullName' => 'string',
        'Division' => 'int',
        'EndDate' => 'datetime',
        'ExpenseNonDeductiblePercentage' => 'float',
        'GLAccount' => 'guid',
        'LineNumber' => 'int',
        'Modified' => 'datetime',
        'Modifier' => 'guid',
        'ModifierFullName' => 'string',
        'PrivateUsePercentage' => 'float',
        'StartDate' => 'datetime',
        'VATNonDeductiblePercentage' => 'float',
    ];
}
