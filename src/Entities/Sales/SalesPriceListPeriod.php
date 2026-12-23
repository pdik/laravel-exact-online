<?php

declare(strict_types=1);

namespace Pdik\ExactOnline\Entities\Sales;

use Carbon\CarbonImmutable;
use Pdik\ExactOnline\Entities\Entity;

/**
 * /api/v1/{division}/sales/SalesPriceListPeriods (GET)
 *
 * @see https://start.exactonline.nl/docs/HlpRestAPIResourcesDetails.aspx?name=SalesSalesPriceListPeriods
 *
 * @property string|null $ID Primary key. Price list period ID
 * @property CarbonImmutable|null $Created Creation date
 * @property string|null $Creator User ID of creator
 * @property string|null $CreatorFullName Name of creator
 * @property string|null $Currency All prices in the price list are stored in this currency
 * @property int|null $Division Division code
 * @property CarbonImmutable|null $EndDate Date when the price list should become inactive
 * @property CarbonImmutable|null $Modified Last modified date
 * @property string|null $Modifier User ID of modifier
 * @property string|null $ModifierFullName Name of modifier
 * @property string|null $PriceList Price list ID
 * @property CarbonImmutable|null $StartDate Date for the price list start activate
 * @property int|null $Type Indicate the type of price list : 1-Basic, 2-Special offer
 */
class SalesPriceListPeriod extends Entity
{
    public const string PATH = 'sales/SalesPriceListPeriods';

    public const array METHODS = ['GET'];

    public const ?string SCOPE = 'sales-prices';

    public const array TYPES = [
        'ID' => 'guid',
        'Created' => 'datetime',
        'Creator' => 'guid',
        'CreatorFullName' => 'string',
        'Currency' => 'string',
        'Division' => 'int',
        'EndDate' => 'datetime',
        'Modified' => 'datetime',
        'Modifier' => 'guid',
        'ModifierFullName' => 'string',
        'PriceList' => 'guid',
        'StartDate' => 'datetime',
        'Type' => 'int',
    ];
}
