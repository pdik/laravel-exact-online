<?php

declare(strict_types=1);

namespace Pdik\ExactOnline\Entities\Read;

use Pdik\ExactOnline\Entities\Entity;

/**
 * /api/v1/{division}/read/financial/RevenueListByYearAndStatus (GET)
 *
 * @see https://start.exactonline.nl/docs/HlpRestAPIResourcesDetails.aspx?name=ReadFinancialRevenueListByYearAndStatus
 *
 * @property int|null $Period Reporting period
 * @property int|null $Year Current Reporting year
 * @property float|null $Amount Total amount in the default currency of the company
 */
class FinancialRevenueListByYearAndStatus extends Entity
{
    public const string PATH = 'read/financial/RevenueListByYearAndStatus';

    public const array METHODS = ['GET'];

    public const array KEY = ['Period', 'Year'];

    public const ?string SCOPE = 'financial-accounting';

    public const array TYPES = [
        'Period' => 'int',
        'Year' => 'int',
        'Amount' => 'float',
    ];
}
