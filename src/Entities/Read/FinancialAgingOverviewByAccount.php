<?php

declare(strict_types=1);

namespace Pdik\ExactOnline\Entities\Read;

use Pdik\ExactOnline\Entities\Entity;

/**
 * /api/v1/{division}/read/financial/AgingOverviewByAccount (GET)
 *
 * @see https://start.exactonline.nl/docs/HlpRestAPIResourcesDetails.aspx?name=ReadFinancialAgingOverviewByAccount
 *
 * @property int|null $AgeGroup Primary key
 * @property string|null $AgeGroupDescription Description of AgeGroup
 * @property float|null $AmountPayable Amount payable
 * @property float|null $AmountReceivable Amount receivable
 * @property string|null $CurrencyCode Code of Currency
 */
class FinancialAgingOverviewByAccount extends Entity
{
    public const string PATH = 'read/financial/AgingOverviewByAccount';

    public const array METHODS = ['GET'];

    public const array KEY = ['AgeGroup'];

    public const ?string SCOPE = 'financial-receivables financial-payables';

    public const array TYPES = [
        'AgeGroup' => 'int',
        'AgeGroupDescription' => 'string',
        'AmountPayable' => 'float',
        'AmountReceivable' => 'float',
        'CurrencyCode' => 'string',
    ];
}
