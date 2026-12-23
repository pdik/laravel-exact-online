<?php

declare(strict_types=1);

namespace Pdik\ExactOnline\Entities\Financial;

use Carbon\CarbonImmutable;
use Pdik\ExactOnline\Entities\Entity;

/**
 * /api/v1/{division}/financial/FinancialPeriods (GET)
 *
 * @see https://start.exactonline.nl/docs/HlpRestAPIResourcesDetails.aspx?name=FinancialFinancialPeriods
 *
 * @property string|null $ID Primary key
 * @property CarbonImmutable|null $Created Creation date
 * @property string|null $Creator User ID of creator
 * @property string|null $CreatorFullName Name of creator
 * @property int|null $Division Division code
 * @property CarbonImmutable|null $EndDate The end date of the period
 * @property int|null $FinPeriod The financial period. Usually the period is a month or quarter with period 1 starting on the first of January.
 * @property int|null $FinYear The financial year. The financial year and calendar year are not always aligned.
 * @property CarbonImmutable|null $Modified Last modified date
 * @property string|null $Modifier User ID of modifier
 * @property string|null $ModifierFullName Name of modifier
 * @property CarbonImmutable|null $StartDate The start date of a period. A start date should always succeed a previous end date. Except for the first year/period combination
 */
class FinancialPeriod extends Entity
{
    public const string PATH = 'financial/FinancialPeriods';

    public const array METHODS = ['GET'];

    public const ?string SCOPE = 'financial-accounting';

    public const array TYPES = [
        'ID' => 'guid',
        'Created' => 'datetime',
        'Creator' => 'guid',
        'CreatorFullName' => 'string',
        'Division' => 'int',
        'EndDate' => 'datetime',
        'FinPeriod' => 'int',
        'FinYear' => 'int',
        'Modified' => 'datetime',
        'Modifier' => 'guid',
        'ModifierFullName' => 'string',
        'StartDate' => 'datetime',
    ];
}
