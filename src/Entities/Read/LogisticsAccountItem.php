<?php

declare(strict_types=1);

namespace Pdik\ExactOnline\Entities\Read;

use Carbon\CarbonImmutable;
use Pdik\ExactOnline\Entities\Entity;

/**
 * /api/v1/{division}/read/logistics/AccountItems (GET)
 *
 * @see https://start.exactonline.nl/docs/HlpRestAPIResourcesDetails.aspx?name=ReadLogisticsAccountItems
 *
 * @property string|null $ID Item
 * @property string|null $Account Account
 * @property string|null $Barcode Barcode
 * @property string|null $Code Item code
 * @property string|null $CostPriceCurrency Currency of cost price
 * @property float|null $CostPriceNew New cost price
 * @property float|null $CostPriceStandard Standard cost price
 * @property CarbonImmutable|null $Created Creation date
 * @property string|null $Creator User ID of the creator
 * @property string|null $CreatorFullName Name of the creator
 * @property float|null $DefaultSalesPrice Default sales price
 * @property string|null $Description Item Description
 * @property int|null $Division Division code
 * @property CarbonImmutable|null $EndDate End date
 * @property bool|null $IsFractionAllowedItem Indicates if decimals are allowed in quantities
 * @property bool|null $IsSalesItem Indicates if the item can be sold
 * @property bool|null $IsStockItem If you have the Trade or Manufacturing license and you check this property, the item will be shown in the stock positions overview, stock co...
 * @property int|null $IsTaxableItem Indicates if tax needs to be calculated for this item
 * @property int|null $IsWebshopItem Indicates if this is a webshop item
 * @property string|null $ItemGroup Item group
 * @property string|null $ItemGroupCode Code of Item group
 * @property string|null $ItemGroupDescription Description of Item group
 * @property float|null $Margin Margin
 * @property float|null $Markup Markup
 * @property CarbonImmutable|null $Modified Last modified date
 * @property string|null $Modifier User ID of the last modifier
 * @property string|null $ModifierFullName Name of the last modifier
 * @property string|null $Notes Extra remarks
 * @property string|null $PictureName File name of picture
 * @property string|null $PictureThumbnailUrl Url where thumbnail picture can be retrieved
 * @property string|null $PictureUrl Url where picture can be retrieved
 * @property float|null $ProjectedStock The quantity of stock projected given all planned future stock changes
 * @property int|null $PurchaseLeadDays Number of days before purchase arrives
 * @property float|null $QuantityToBeConsumed Quantity to be consumed
 * @property float|null $QuantityToBeDelivered Quantity to be delivered
 * @property float|null $QuantityToBeProduced Quantity to be produced
 * @property float|null $QuantityToBeReceived Quantity to be received
 * @property float|null $ReservedStock Quantity in stock that is reserved
 * @property string|null $SalesCurrency Currency of sales price
 * @property float|null $SalesPrice Sales price
 * @property string|null $SalesVatCode Sales vat code
 * @property string|null $SalesVatCodeDescription Description of Sales vat code
 * @property CarbonImmutable|null $StartDate Start date
 * @property float|null $Stock Quantity that is in stock
 * @property string|null $Unit Unit
 * @property string|null $UnitCode Code of unit
 * @property string|null $UnitDescription Description of unit
 * @property string|null $UnitType Type of unit: A=Area, L=Length, O=Other, T=Time, V=Volume, W=Weight
 */
class LogisticsAccountItem extends Entity
{
    public const string PATH = 'read/logistics/AccountItems';

    public const array METHODS = ['GET'];

    public const ?string SCOPE = 'logistics-items';

    public const array TYPES = [
        'ID' => 'guid',
        'Account' => 'guid',
        'Barcode' => 'string',
        'Code' => 'string',
        'CostPriceCurrency' => 'string',
        'CostPriceNew' => 'float',
        'CostPriceStandard' => 'float',
        'Created' => 'datetime',
        'Creator' => 'guid',
        'CreatorFullName' => 'string',
        'DefaultSalesPrice' => 'float',
        'Description' => 'string',
        'Division' => 'int',
        'EndDate' => 'datetime',
        'IsFractionAllowedItem' => 'bool',
        'IsSalesItem' => 'bool',
        'IsStockItem' => 'bool',
        'IsTaxableItem' => 'int',
        'IsWebshopItem' => 'int',
        'ItemGroup' => 'guid',
        'ItemGroupCode' => 'string',
        'ItemGroupDescription' => 'string',
        'Margin' => 'float',
        'Markup' => 'float',
        'Modified' => 'datetime',
        'Modifier' => 'guid',
        'ModifierFullName' => 'string',
        'Notes' => 'string',
        'PictureName' => 'string',
        'PictureThumbnailUrl' => 'string',
        'PictureUrl' => 'string',
        'ProjectedStock' => 'float',
        'PurchaseLeadDays' => 'int',
        'QuantityToBeConsumed' => 'float',
        'QuantityToBeDelivered' => 'float',
        'QuantityToBeProduced' => 'float',
        'QuantityToBeReceived' => 'float',
        'ReservedStock' => 'float',
        'SalesCurrency' => 'string',
        'SalesPrice' => 'float',
        'SalesVatCode' => 'string',
        'SalesVatCodeDescription' => 'string',
        'StartDate' => 'datetime',
        'Stock' => 'float',
        'Unit' => 'guid',
        'UnitCode' => 'string',
        'UnitDescription' => 'string',
        'UnitType' => 'string',
    ];
}
