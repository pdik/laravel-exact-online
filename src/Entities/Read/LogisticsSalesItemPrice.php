<?php

declare(strict_types=1);

namespace Pdik\ExactOnline\Entities\Read;

use Pdik\ExactOnline\Entities\Entity;

/**
 * /api/v1/{division}/read/logistics/SalesItemPrice (GET)
 *
 * @see https://start.exactonline.nl/docs/HlpRestAPIResourcesDetails.aspx?name=ReadLogisticsSalesItemPrice
 *
 * @property string|null $CurrencyCode
 * @property string|null $ItemCode Code of Item
 * @property string|null $ItemDescription Description of Item
 * @property string|null $ItemId
 * @property float|null $PriceExcludingVAT
 * @property float|null $PriceIncludingVAT
 * @property string|null $UnitCode
 * @property string|null $UnitDescription Description of the price unit
 * @property string|null $VATCode
 */
class LogisticsSalesItemPrice extends Entity
{
    public const string PATH = 'read/logistics/SalesItemPrice';

    public const array METHODS = ['GET'];

    public const array KEY = [];

    public const ?string SCOPE = 'sales-prices';

    public const array TYPES = [
        'CurrencyCode' => 'string',
        'ItemCode' => 'string',
        'ItemDescription' => 'string',
        'ItemId' => 'guid',
        'PriceExcludingVAT' => 'float',
        'PriceIncludingVAT' => 'float',
        'UnitCode' => 'string',
        'UnitDescription' => 'string',
        'VATCode' => 'string',
    ];
}
