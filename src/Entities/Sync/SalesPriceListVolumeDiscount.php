<?php

declare(strict_types=1);

namespace Pdik\ExactOnline\Entities\Sync;

use Carbon\CarbonImmutable;
use Pdik\ExactOnline\Entities\Entity;

/**
 * /api/v1/{division}/sync/Sales/SalesPriceListVolumeDiscounts (GET)
 *
 * @see https://start.exactonline.nl/docs/HlpRestAPIResourcesDetails.aspx?name=SyncSalesSalesPriceListVolumeDiscounts
 *
 * @property int|null $Timestamp Timestamp
 * @property string|null $BasePrice ID of the base price. If base price = use the standard sales price, it shows null. If base price = set sales price, it shows ID of the sales...
 * @property float|null $BasePriceAmount Amount of the base price. If base price = use the standard sales price, it shows the latest item sales price. If base price = set sales pric...
 * @property CarbonImmutable|null $Created Creation date
 * @property string|null $Creator User ID of creator
 * @property string|null $CreatorFullName Name of creator
 * @property float|null $Discount Discount
 * @property int|null $Division Division code
 * @property int|null $EntryMethod Indicates whether discount or the new price is leading : 1-Discount, 2-New price. Scenario 1. When entry method is Discount and use base pri...
 * @property string|null $ID Primary key
 * @property string|null $Item Item ID
 * @property string|null $ItemCode Item code
 * @property string|null $ItemDescription Description of the item
 * @property string|null $ItemGroup Item group ID
 * @property string|null $ItemGroupCode Item group code
 * @property string|null $ItemGroupDescription Item group description
 * @property CarbonImmutable|null $Modified Last modified date
 * @property string|null $Modifier User ID of modifier
 * @property string|null $ModifierFullName Name of modifier
 * @property float|null $NewPrice New price after discount
 * @property float|null $NumberOfItemsPerUnit Number of the item per unit
 * @property string|null $PriceListCode Code of the PriceList
 * @property string|null $PriceListDescription Description of the PriceList
 * @property string|null $PriceListPeriod Price list period ID
 * @property float|null $Quantity Quantity
 * @property string|null $Unit Unit
 * @property string|null $UnitDescription Description of the unit
 */
class SalesPriceListVolumeDiscount extends Entity
{
    public const string PATH = 'sync/Sales/SalesPriceListVolumeDiscounts';

    public const array METHODS = ['GET'];

    public const array KEY = ['Timestamp'];

    public const ?string SCOPE = 'sales-prices';

    public const array TYPES = [
        'Timestamp' => 'int64',
        'BasePrice' => 'guid',
        'BasePriceAmount' => 'float',
        'Created' => 'datetime',
        'Creator' => 'guid',
        'CreatorFullName' => 'string',
        'Discount' => 'float',
        'Division' => 'int',
        'EntryMethod' => 'int',
        'ID' => 'guid',
        'Item' => 'guid',
        'ItemCode' => 'string',
        'ItemDescription' => 'string',
        'ItemGroup' => 'guid',
        'ItemGroupCode' => 'string',
        'ItemGroupDescription' => 'string',
        'Modified' => 'datetime',
        'Modifier' => 'guid',
        'ModifierFullName' => 'string',
        'NewPrice' => 'float',
        'NumberOfItemsPerUnit' => 'float',
        'PriceListCode' => 'string',
        'PriceListDescription' => 'string',
        'PriceListPeriod' => 'guid',
        'Quantity' => 'float',
        'Unit' => 'string',
        'UnitDescription' => 'string',
    ];
}
