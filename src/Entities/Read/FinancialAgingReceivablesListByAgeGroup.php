<?php

declare(strict_types=1);

namespace Pdik\ExactOnline\Entities\Read;

use Pdik\ExactOnline\Entities\Entity;

/**
 * /api/v1/{division}/read/financial/AgingReceivablesListByAgeGroup (GET)
 *
 * @see https://start.exactonline.nl/docs/HlpRestAPIResourcesDetails.aspx?name=ReadFinancialAgingReceivablesListByAgeGroup
 *
 * @property string|null $AccountId Primary key
 * @property string|null $AccountCode Code of Account
 * @property string|null $AccountName Name of Account
 * @property int|null $AgeGroup1 Age group 1
 * @property float|null $AgeGroup1Amount Amount of age group 1
 * @property string|null $AgeGroup1Description Description of AgeGroup1
 * @property int|null $AgeGroup2 Age group 2
 * @property float|null $AgeGroup2Amount Amount of age group 2
 * @property string|null $AgeGroup2Description Description of AgeGroup2
 * @property int|null $AgeGroup3 Age group 3
 * @property float|null $AgeGroup3Amount Amount of age group 3
 * @property string|null $AgeGroup3Description Description of AgeGroup3
 * @property int|null $AgeGroup4 Age group 4
 * @property float|null $AgeGroup4Amount Amount of age group 4
 * @property string|null $AgeGroup4Description Description of AgeGroup4
 * @property string|null $CurrencyCode Code of Currency
 * @property float|null $TotalAmount Total amount of all age groups
 */
class FinancialAgingReceivablesListByAgeGroup extends Entity
{
    public const string PATH = 'read/financial/AgingReceivablesListByAgeGroup';

    public const array METHODS = ['GET'];

    public const array KEY = ['AccountId'];

    public const ?string SCOPE = 'financial-receivables';

    public const array TYPES = [
        'AccountId' => 'guid',
        'AccountCode' => 'string',
        'AccountName' => 'string',
        'AgeGroup1' => 'int',
        'AgeGroup1Amount' => 'float',
        'AgeGroup1Description' => 'string',
        'AgeGroup2' => 'int',
        'AgeGroup2Amount' => 'float',
        'AgeGroup2Description' => 'string',
        'AgeGroup3' => 'int',
        'AgeGroup3Amount' => 'float',
        'AgeGroup3Description' => 'string',
        'AgeGroup4' => 'int',
        'AgeGroup4Amount' => 'float',
        'AgeGroup4Description' => 'string',
        'CurrencyCode' => 'string',
        'TotalAmount' => 'float',
    ];
}
