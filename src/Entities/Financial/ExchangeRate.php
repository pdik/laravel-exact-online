<?php

declare(strict_types=1);

namespace Pdik\ExactOnline\Entities\Financial;

use Carbon\CarbonImmutable;
use Pdik\ExactOnline\Entities\Entity;

/**
 * /api/v1/{division}/financial/ExchangeRates (GET, POST, PUT, DELETE)
 *
 * @see https://start.exactonline.nl/docs/HlpRestAPIResourcesDetails.aspx?name=FinancialExchangeRates
 *
 * @property string|null $ID Primary key
 * @property CarbonImmutable|null $Created Creation date
 * @property string|null $Creator User ID of creator
 * @property string|null $CreatorFullName Name of creator
 * @property int|null $Division Division code
 * @property CarbonImmutable|null $Modified Last modified date
 * @property string|null $Modifier User ID of modifier
 * @property string|null $ModifierFullName Name of modifier
 * @property float|null $Rate The exchange rate is stored as 1 TARGET CURRENCY = 1/x SOURCE CURRENCY
 * @property string|null $SourceCurrency The foreign currency
 * @property string|null $SourceCurrencyDescription Description of the foreign currency
 * @property CarbonImmutable|null $StartDate The date as of which the rate is valid. The rate is valid until a next rate is defined
 * @property string|null $TargetCurrency The default currency of the division
 * @property string|null $TargetCurrencyDescription Description of the default currency
 */
class ExchangeRate extends Entity
{
    public const string PATH = 'financial/ExchangeRates';

    public const array METHODS = ['GET', 'POST', 'PUT', 'DELETE'];

    public const ?string SCOPE = 'financial-currencies';

    public const array TYPES = [
        'ID' => 'guid',
        'Created' => 'datetime',
        'Creator' => 'guid',
        'CreatorFullName' => 'string',
        'Division' => 'int',
        'Modified' => 'datetime',
        'Modifier' => 'guid',
        'ModifierFullName' => 'string',
        'Rate' => 'float',
        'SourceCurrency' => 'string',
        'SourceCurrencyDescription' => 'string',
        'StartDate' => 'datetime',
        'TargetCurrency' => 'string',
        'TargetCurrencyDescription' => 'string',
    ];

    public const array REQUIRED = [
        'SourceCurrency',
    ];

    public const array READ_ONLY = [
        'Created',
        'Creator',
        'CreatorFullName',
        'Division',
        'Modified',
        'Modifier',
        'ModifierFullName',
        'SourceCurrencyDescription',
        'TargetCurrency',
        'TargetCurrencyDescription',
    ];

    public const array CREATE_ONLY = [
        'ID',
    ];
}
