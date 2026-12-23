<?php

declare(strict_types=1);

namespace Pdik\ExactOnline\Entities\Logistics;

use Carbon\CarbonImmutable;
use Pdik\ExactOnline\Entities\Entity;

/**
 * /api/v1/{division}/logistics/SupplierItem (GET, POST, PUT, DELETE)
 *
 * @see https://start.exactonline.nl/docs/HlpRestAPIResourcesDetails.aspx?name=LogisticsSupplierItem
 *
 * @property string|null $ID Primary key
 * @property string|null $Barcode This is the barcode for the unit other than standard unit of the item. Only supported by the Premium for Wholesale & Distribution and Manufa...
 * @property int|null $CopyRemarks Copy purchase remarks to purchase lines
 * @property string|null $CountryOfOrigin Country of origin code
 * @property string|null $CountryOfOriginDescription Description of country of origin
 * @property CarbonImmutable|null $Created Creation date
 * @property string|null $Creator User ID of creator
 * @property string|null $CreatorFullName Name of creator
 * @property string|null $Currency Currency of item price
 * @property string|null $CurrencyDescription Description of currency of item price
 * @property int|null $Division Division code
 * @property int|null $DropShipment Indicates that the supplier will deliver the item directly to customer. Values: 0 = No, 1 = Yes, 2 = Optional
 * @property CarbonImmutable|null $EndDate Together with StartDate this determines whether the price is active
 * @property string|null $Item Item ID
 * @property string|null $ItemCode Item code
 * @property string|null $ItemDescription Description of Item
 * @property string|null $ItemUnit Item Unit
 * @property string|null $ItemUnitCode Item Unit Code
 * @property string|null $ItemUnitDescription Item Unit Description
 * @property bool|null $MainSupplier Indicates this is a main supplier
 * @property float|null $MinimumQuantity Minimum quantity of the item for purchase, only available for Wholesale & Distribution (Professional and Premium only)
 * @property CarbonImmutable|null $Modified Last modified date
 * @property string|null $Modifier User ID of modifier
 * @property string|null $ModifierFullName Name of modifier
 * @property string|null $Notes Notes
 * @property int|null $PurchaseLeadTime The number of days between placing an order with a supplier and receiving items from the supplier
 * @property int|null $PurchaseLotSize Lot size of the item for purchase, only available for Wholesale & Distribution (Premium only)
 * @property float|null $PurchasePrice Purchase price. If neither active nor future price exists, it shows 0 when GET
 * @property string|null $PurchaseUnit Unit code
 * @property string|null $PurchaseUnitDescription Description of unit
 * @property float|null $PurchaseUnitFactor This is the multiplication factor when going from default item unit to the unit of this price
 * @property string|null $PurchaseVATCode VAT code
 * @property string|null $PurchaseVATCodeDescription Description of VAT
 * @property CarbonImmutable|null $StartDate Together with EndDate this determines whether the price is active
 * @property string|null $Supplier Supplier ID
 * @property string|null $SupplierCode Supplier code
 * @property string|null $SupplierDescription Description of supplier
 * @property string|null $SupplierItemCode Supplier's item code
 */
class SupplierItem extends Entity
{
    public const string PATH = 'logistics/SupplierItem';

    public const array METHODS = ['GET', 'POST', 'PUT', 'DELETE'];

    public const ?string SCOPE = 'logistics-items';

    public const array TYPES = [
        'ID' => 'guid',
        'Barcode' => 'string',
        'CopyRemarks' => 'int',
        'CountryOfOrigin' => 'string',
        'CountryOfOriginDescription' => 'string',
        'Created' => 'datetime',
        'Creator' => 'guid',
        'CreatorFullName' => 'string',
        'Currency' => 'string',
        'CurrencyDescription' => 'string',
        'Division' => 'int',
        'DropShipment' => 'int',
        'EndDate' => 'datetime',
        'Item' => 'guid',
        'ItemCode' => 'string',
        'ItemDescription' => 'string',
        'ItemUnit' => 'guid',
        'ItemUnitCode' => 'string',
        'ItemUnitDescription' => 'string',
        'MainSupplier' => 'bool',
        'MinimumQuantity' => 'float',
        'Modified' => 'datetime',
        'Modifier' => 'guid',
        'ModifierFullName' => 'string',
        'Notes' => 'string',
        'PurchaseLeadTime' => 'int',
        'PurchaseLotSize' => 'int',
        'PurchasePrice' => 'float',
        'PurchaseUnit' => 'string',
        'PurchaseUnitDescription' => 'string',
        'PurchaseUnitFactor' => 'float',
        'PurchaseVATCode' => 'string',
        'PurchaseVATCodeDescription' => 'string',
        'StartDate' => 'datetime',
        'Supplier' => 'guid',
        'SupplierCode' => 'string',
        'SupplierDescription' => 'string',
        'SupplierItemCode' => 'string',
    ];

    public const array REQUIRED = [
        'Item',
        'ItemUnit',
        'PurchasePrice',
        'PurchaseUnit',
        'Supplier',
    ];

    public const array READ_ONLY = [
        'Barcode',
        'CountryOfOriginDescription',
        'Created',
        'Creator',
        'CreatorFullName',
        'CurrencyDescription',
        'Division',
        'EndDate',
        'ItemCode',
        'ItemDescription',
        'ItemUnitCode',
        'ItemUnitDescription',
        'Modified',
        'Modifier',
        'ModifierFullName',
        'PurchaseUnitDescription',
        'PurchaseVATCodeDescription',
        'StartDate',
        'SupplierCode',
        'SupplierDescription',
    ];

    public const array CREATE_ONLY = [
        'ID',
    ];
}
