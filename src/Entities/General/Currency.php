<?php

declare(strict_types=1);

namespace Pdik\ExactOnline\Entities\General;

use Carbon\CarbonImmutable;
use Pdik\ExactOnline\Entities\Entity;

/**
 * /api/v1/{division}/general/Currencies (GET)
 *
 * @see https://start.exactonline.nl/docs/HlpRestAPIResourcesDetails.aspx?name=GeneralCurrencies
 *
 * @property string|null $Code Primary key
 * @property float|null $AmountPrecision Defines the number of decimals of the exchange rate used to calculate the amount in domestic currency from the amount in foreign currency
 * @property CarbonImmutable|null $Created Creation date
 * @property string|null $Description Description of the currency
 * @property CarbonImmutable|null $Modified Last modified date
 * @property float|null $PricePrecision Defines the number of decimals used to calculate the item price in created invoices
 */
class Currency extends Entity
{
    public const string PATH = 'general/Currencies';

    public const array METHODS = ['GET'];

    public const array KEY = ['Code'];

    public const ?string SCOPE = 'financial-currencies';

    public const array TYPES = [
        'Code' => 'string',
        'AmountPrecision' => 'float',
        'Created' => 'datetime',
        'Description' => 'string',
        'Modified' => 'datetime',
        'PricePrecision' => 'float',
    ];
}
