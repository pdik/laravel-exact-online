<?php

declare(strict_types=1);

namespace Pdik\ExactOnline\Entities\Read;

use Pdik\ExactOnline\Entities\Entity;

/**
 * /api/v1/{division}/read/financial/ProfitLossOverview (GET)
 *
 * @see https://start.exactonline.nl/docs/HlpRestAPIResourcesDetails.aspx?name=ReadFinancialProfitLossOverview
 *
 * @property int|null $CurrentYear Primary key, Current year
 * @property float|null $CostsCurrentPeriod Total cost for the current year and period
 * @property float|null $CostsCurrentYear Total cost for the current year
 * @property float|null $CostsPreviousYear Total cost for the previous year
 * @property float|null $CostsPreviousYearPeriod Total cost for the previous year and period
 * @property string|null $CurrencyCode Currency code
 * @property int|null $CurrentPeriod Current period
 * @property int|null $PreviousYear Previous year
 * @property int|null $PreviousYearPeriod Period in previous year
 * @property float|null $ResultCurrentPeriod Results of current year and period
 * @property float|null $ResultCurrentYear Results of current year
 * @property float|null $ResultPreviousYear Results of previous year
 * @property float|null $ResultPreviousYearPeriod Results of previous year and period
 * @property float|null $RevenueCurrentPeriod Total revenue for the current year and period
 * @property float|null $RevenueCurrentYear Total revenue for the current year
 * @property float|null $RevenuePreviousYear Total revenue for the previous year
 * @property float|null $RevenuePreviousYearPeriod Total revenue for the previous year and period
 */
class FinancialProfitLossOverview extends Entity
{
    public const string PATH = 'read/financial/ProfitLossOverview';

    public const array METHODS = ['GET'];

    public const array KEY = ['CurrentYear'];

    public const ?string SCOPE = 'financial-accounting';

    public const array TYPES = [
        'CurrentYear' => 'int',
        'CostsCurrentPeriod' => 'float',
        'CostsCurrentYear' => 'float',
        'CostsPreviousYear' => 'float',
        'CostsPreviousYearPeriod' => 'float',
        'CurrencyCode' => 'string',
        'CurrentPeriod' => 'int',
        'PreviousYear' => 'int',
        'PreviousYearPeriod' => 'int',
        'ResultCurrentPeriod' => 'float',
        'ResultCurrentYear' => 'float',
        'ResultPreviousYear' => 'float',
        'ResultPreviousYearPeriod' => 'float',
        'RevenueCurrentPeriod' => 'float',
        'RevenueCurrentYear' => 'float',
        'RevenuePreviousYear' => 'float',
        'RevenuePreviousYearPeriod' => 'float',
    ];
}
