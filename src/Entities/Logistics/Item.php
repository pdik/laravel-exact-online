<?php

declare(strict_types=1);

namespace Pdik\ExactOnline\Entities\Logistics;

use Carbon\CarbonImmutable;
use Pdik\ExactOnline\Entities\Entity;

/**
 * /api/v1/{division}/logistics/Items (GET, POST, PUT, DELETE)
 *
 * @see https://start.exactonline.nl/docs/HlpRestAPIResourcesDetails.aspx?name=LogisticsItems
 *
 * @property string|null $ID A guid that is the unique identifier of the item
 * @property float|null $AverageCost The current average cost price
 * @property string|null $Barcode Barcode of the item (numeric string)
 * @property float|null $BarEnd Bar end value for bar-based calculator types
 * @property string|null $CalculatedArea Calculated area unit code mapped from the active shape
 * @property string|null $CalculatedLength Calculated length unit code mapped from the active shape
 * @property string|null $CalculatedVolume Calculated volume unit code mapped from the active shape
 * @property string|null $CalculatedWeight Calculated weight unit code mapped from the active shape
 * @property int|null $CalculatedWholeBars Indicates whole bars setting for applicable shape calculator types
 * @property int|null $CalculatedWholeEaches Indicates whole eaches setting for applicable shape calculator types
 * @property int|null $CalculatedWholePiecesPerBar Indicates whole pieces per bar setting for applicable shape calculator types
 * @property int|null $CalculatedWholePiecesPerSheet Indicates whole pieces per sheet setting for applicable shape calculator types
 * @property int|null $CalculatedWholeSheets Indicates whole sheets setting for applicable shape calculator types
 * @property int|null $CalculatorType Shape/material calculator type used in Manufacturing: 0=Fixed, 1=MaterialsPerPiece, 2=PiecesPerMaterial, 3=PiecesPerBar, 4=PiecesPerSheet, 5...
 * @property string|null $CalculatorTypeDescription Description of CalculatorType
 * @property int|null $CalculatorUnitFactorType Conversion factor type between stock and shape unit: 1=1 stock unit = X shape units, 2=1 shape unit = X stock units
 * @property string|null $CalculatorUOM Unit of measure code used for stock/dimension ratio
 * @property string|null $Class_01 Item class code referring to ItemClasses with ClassID 1
 * @property string|null $Class_02 Item class code referring to ItemClasses with ClassID 2
 * @property string|null $Class_03 Item class code referring to ItemClasses with ClassID 3
 * @property string|null $Class_04 Item class code referring to ItemClasses with ClassID 4
 * @property string|null $Class_05 Item class code referring to ItemClasses with ClassID 5
 * @property string|null $Class_06 Item class code referring to ItemClasses with ClassID 6
 * @property string|null $Class_07 Item class code referring to ItemClasses with ClassID 7
 * @property string|null $Class_08 Item class code referring to ItemClasses with ClassID 8
 * @property string|null $Class_09 Item class code referring to ItemClasses with ClassID 9
 * @property string|null $Class_10 Item class code referring to ItemClasses with ClassID 10
 * @property string|null $Code Item code
 * @property int|null $CopyRemarks Copy sales remarks to sales lines
 * @property string|null $CostPriceCurrency The currency of the current and proposed cost price
 * @property float|null $CostPriceNew Proposed cost price
 * @property float|null $CostPriceStandard The current standard cost price
 * @property CarbonImmutable|null $Created Creation date
 * @property string|null $Creator User ID of creator
 * @property string|null $CreatorFullName Name of creator
 * @property string|null $CustomField Custom field endpoint. Provided only for the Exact Online Premium users.
 * @property float|null $Depth Depth of the shape item
 * @property string|null $Description Description of the item
 * @property int|null $Division Division code
 * @property CarbonImmutable|null $EndDate Together with StartDate this determines if the item is active
 * @property string|null $ExtraDescription Extra description text, slightly longer than the regular description (255 instead of 60)
 * @property bool|null $FreeBoolField_01 Free boolean field 1
 * @property bool|null $FreeBoolField_02 Free boolean field 2
 * @property bool|null $FreeBoolField_03 Free boolean field 3
 * @property bool|null $FreeBoolField_04 Free boolean field 4
 * @property bool|null $FreeBoolField_05 Free boolean field 5
 * @property CarbonImmutable|null $FreeDateField_01 Free date field 1
 * @property CarbonImmutable|null $FreeDateField_02 Free date field 2
 * @property CarbonImmutable|null $FreeDateField_03 Free date field 3
 * @property CarbonImmutable|null $FreeDateField_04 Free date field 4
 * @property CarbonImmutable|null $FreeDateField_05 Free date field 5
 * @property float|null $FreeNumberField_01 Free numeric field 1
 * @property float|null $FreeNumberField_02 Free numeric field 2
 * @property float|null $FreeNumberField_03 Free numeric field 3
 * @property float|null $FreeNumberField_04 Free numeric field 4
 * @property float|null $FreeNumberField_05 Free numeric field 5
 * @property float|null $FreeNumberField_06 Free numeric field 6
 * @property float|null $FreeNumberField_07 Free numeric field 7
 * @property float|null $FreeNumberField_08 Free numeric field 8
 * @property string|null $FreeTextField_01 Free text field 1
 * @property string|null $FreeTextField_02 Free text field 2
 * @property string|null $FreeTextField_03 Free text field 3
 * @property string|null $FreeTextField_04 Free text field 4
 * @property string|null $FreeTextField_05 Free text field 5
 * @property string|null $FreeTextField_06 Free text field 6
 * @property string|null $FreeTextField_07 Free text field 7
 * @property string|null $FreeTextField_08 Free text field 8
 * @property string|null $FreeTextField_09 Free text field 9
 * @property string|null $FreeTextField_10 Free text field 10
 * @property string|null $GLCosts GL account the cost entries will be booked on. This overrules the GL account from the item group. If the license contains 'Intuit integratio...
 * @property string|null $GLCostsCode Code of GL account for costs
 * @property string|null $GLCostsDescription Description of GLCosts
 * @property string|null $GLRevenue GL account the revenue will be booked on. This overrules the GL account from the item group. If the license contains 'Intuit integration' th...
 * @property string|null $GLRevenueCode Code of GLRevenue
 * @property string|null $GLRevenueDescription Description of GLRevenue
 * @property string|null $GLStock GL account the stock entries will be booked on. This overrules the GL account from the item group. If the license contains 'Intuit integrati...
 * @property string|null $GLStockCode Code of GL account for stock
 * @property string|null $GLStockDescription Description of GLStock
 * @property float|null $GrossWeight Gross weight for international goods shipments
 * @property int|null $IsBatchItem Indicates if batches are used for this item
 * @property bool|null $IsFractionAllowedItem Indicates if fractions (for example 0.35) are allowed for quantities of this item
 * @property int|null $IsMakeItem Indicates that an Item is produced to Inventory, not purchased
 * @property int|null $IsNewContract Only used for packages (IsPackageItem=1). To indicate if this package is a new contract type package
 * @property int|null $IsOnDemandItem Is On demand Item
 * @property bool|null $IsPackageItem Indicates if the item is a package item. Can only be created in the hosting administration
 * @property bool|null $IsPurchaseItem Indicates if the item can be purchased
 * @property bool|null $IsSalesItem Indicates if the item can be sold
 * @property bool|null $IsSerialItem Indicates that serial numbers are used for this item
 * @property bool|null $IsStockItem If you have the Trade or Manufacturing license and you check this property the item will be shown in the stock positions overview, stock cou...
 * @property bool|null $IsSubcontractedItem Indicates if the item is provided by an outside supplier
 * @property int|null $IsTaxableItem Indicates if tax needs to be calculated for this item
 * @property int|null $IsTime Indicates if the item is a time unit item (for example a labor hour item)
 * @property int|null $IsWebshopItem Indicates if the item can be exported to a web shop. If you have the CRM Standalone license, the item will not be available.
 * @property string|null $ItemGroup GUID of Item group of the item
 * @property string|null $ItemGroupCode Code of ItemGroup
 * @property string|null $ItemGroupDescription Description of ItemGroup
 * @property float|null $Length Length of the shape item
 * @property float|null $Margin End/margin scrap of the shape item
 * @property string|null $MeasurementUnit Measurement unit code mapped from the active shape
 * @property CarbonImmutable|null $Modified Last modified date
 * @property string|null $Modifier User ID of modifier
 * @property string|null $ModifierFullName Name of modifier
 * @property float|null $NetWeight Net weight for international goods shipments
 * @property string|null $NetWeightUnit Net Weight unit for international goods shipment, only available in manufacturing packages
 * @property string|null $Notes Notes
 * @property string|null $Picture This field is write-only. The picture can be downloaded through PictureUrl and PictureThumbnailUrl.
 * @property string|null $PictureName File name of picture
 * @property string|null $PictureThumbnailUrl Url where thumbnail picture can be retrieved
 * @property string|null $PictureUrl Url where picture can be retrieved
 * @property float|null $Quantity Conversion factor between stock unit and shape unit
 * @property string|null $SalesVatCode Code of SalesVat
 * @property string|null $SalesVatCodeDescription Description of SalesVatCode
 * @property string|null $SearchCode Search code of the item
 * @property int|null $SecurityLevel Security level (0 - 100)
 * @property float|null $StandardSalesPrice Standard sales price
 * @property CarbonImmutable|null $StartDate Together with EndDate this determines if the item is active
 * @property string|null $StatisticalCode Statistical code
 * @property float|null $StatisticalNetWeight Statistical net weight
 * @property float|null $StatisticalUnits Statistical units
 * @property float|null $StatisticalValue Statistical value
 * @property float|null $Stock Quantity that is in stock
 * @property string|null $Unit The standard unit of this item
 * @property string|null $UnitDescription Description of Unit
 * @property string|null $UnitType Type of unit: A=Area, L=Length, O=Other, T=Time, V=Volume, W=Weight
 * @property float|null $Weight Weight per shape unit
 * @property string|null $WeightPer Weight per unit code
 * @property string|null $WeightUOM Weight unit code
 * @property float|null $Width Width of the shape item
 */
class Item extends Entity
{
    public const string PATH = 'logistics/Items';

    public const array METHODS = ['GET', 'POST', 'PUT', 'DELETE'];

    public const ?string SCOPE = 'logistics-items';

    public const bool WEBHOOK = true;

    public const array TYPES = [
        'ID' => 'guid',
        'AverageCost' => 'float',
        'Barcode' => 'string',
        'BarEnd' => 'float',
        'CalculatedArea' => 'string',
        'CalculatedLength' => 'string',
        'CalculatedVolume' => 'string',
        'CalculatedWeight' => 'string',
        'CalculatedWholeBars' => 'int',
        'CalculatedWholeEaches' => 'int',
        'CalculatedWholePiecesPerBar' => 'int',
        'CalculatedWholePiecesPerSheet' => 'int',
        'CalculatedWholeSheets' => 'int',
        'CalculatorType' => 'int',
        'CalculatorTypeDescription' => 'string',
        'CalculatorUnitFactorType' => 'int',
        'CalculatorUOM' => 'string',
        'Class_01' => 'string',
        'Class_02' => 'string',
        'Class_03' => 'string',
        'Class_04' => 'string',
        'Class_05' => 'string',
        'Class_06' => 'string',
        'Class_07' => 'string',
        'Class_08' => 'string',
        'Class_09' => 'string',
        'Class_10' => 'string',
        'Code' => 'string',
        'CopyRemarks' => 'int',
        'CostPriceCurrency' => 'string',
        'CostPriceNew' => 'float',
        'CostPriceStandard' => 'float',
        'Created' => 'datetime',
        'Creator' => 'guid',
        'CreatorFullName' => 'string',
        'CustomField' => 'string',
        'Depth' => 'float',
        'Description' => 'string',
        'Division' => 'int',
        'EndDate' => 'datetime',
        'ExtraDescription' => 'string',
        'FreeBoolField_01' => 'bool',
        'FreeBoolField_02' => 'bool',
        'FreeBoolField_03' => 'bool',
        'FreeBoolField_04' => 'bool',
        'FreeBoolField_05' => 'bool',
        'FreeDateField_01' => 'datetime',
        'FreeDateField_02' => 'datetime',
        'FreeDateField_03' => 'datetime',
        'FreeDateField_04' => 'datetime',
        'FreeDateField_05' => 'datetime',
        'FreeNumberField_01' => 'float',
        'FreeNumberField_02' => 'float',
        'FreeNumberField_03' => 'float',
        'FreeNumberField_04' => 'float',
        'FreeNumberField_05' => 'float',
        'FreeNumberField_06' => 'float',
        'FreeNumberField_07' => 'float',
        'FreeNumberField_08' => 'float',
        'FreeTextField_01' => 'string',
        'FreeTextField_02' => 'string',
        'FreeTextField_03' => 'string',
        'FreeTextField_04' => 'string',
        'FreeTextField_05' => 'string',
        'FreeTextField_06' => 'string',
        'FreeTextField_07' => 'string',
        'FreeTextField_08' => 'string',
        'FreeTextField_09' => 'string',
        'FreeTextField_10' => 'string',
        'GLCosts' => 'guid',
        'GLCostsCode' => 'string',
        'GLCostsDescription' => 'string',
        'GLRevenue' => 'guid',
        'GLRevenueCode' => 'string',
        'GLRevenueDescription' => 'string',
        'GLStock' => 'guid',
        'GLStockCode' => 'string',
        'GLStockDescription' => 'string',
        'GrossWeight' => 'float',
        'IsBatchItem' => 'int',
        'IsFractionAllowedItem' => 'bool',
        'IsMakeItem' => 'int',
        'IsNewContract' => 'int',
        'IsOnDemandItem' => 'int',
        'IsPackageItem' => 'bool',
        'IsPurchaseItem' => 'bool',
        'IsSalesItem' => 'bool',
        'IsSerialItem' => 'bool',
        'IsStockItem' => 'bool',
        'IsSubcontractedItem' => 'bool',
        'IsTaxableItem' => 'int',
        'IsTime' => 'int',
        'IsWebshopItem' => 'int',
        'ItemGroup' => 'guid',
        'ItemGroupCode' => 'string',
        'ItemGroupDescription' => 'string',
        'Length' => 'float',
        'Margin' => 'float',
        'MeasurementUnit' => 'string',
        'Modified' => 'datetime',
        'Modifier' => 'guid',
        'ModifierFullName' => 'string',
        'NetWeight' => 'float',
        'NetWeightUnit' => 'string',
        'Notes' => 'string',
        'Picture' => 'binary',
        'PictureName' => 'string',
        'PictureThumbnailUrl' => 'string',
        'PictureUrl' => 'string',
        'Quantity' => 'float',
        'SalesVatCode' => 'string',
        'SalesVatCodeDescription' => 'string',
        'SearchCode' => 'string',
        'SecurityLevel' => 'int',
        'StandardSalesPrice' => 'float',
        'StartDate' => 'datetime',
        'StatisticalCode' => 'string',
        'StatisticalNetWeight' => 'float',
        'StatisticalUnits' => 'float',
        'StatisticalValue' => 'float',
        'Stock' => 'float',
        'Unit' => 'string',
        'UnitDescription' => 'string',
        'UnitType' => 'string',
        'Weight' => 'float',
        'WeightPer' => 'string',
        'WeightUOM' => 'string',
        'Width' => 'float',
    ];

    public const array REQUIRED = [
        'Code',
        'Description',
    ];

    public const array READ_ONLY = [
        'BarEnd',
        'CalculatedArea',
        'CalculatedLength',
        'CalculatedVolume',
        'CalculatedWeight',
        'CalculatedWholeBars',
        'CalculatedWholeEaches',
        'CalculatedWholePiecesPerBar',
        'CalculatedWholePiecesPerSheet',
        'CalculatedWholeSheets',
        'CalculatorType',
        'CalculatorTypeDescription',
        'CalculatorUnitFactorType',
        'CalculatorUOM',
        'Created',
        'Creator',
        'CreatorFullName',
        'CustomField',
        'Depth',
        'Division',
        'GLCostsCode',
        'GLCostsDescription',
        'GLRevenueCode',
        'GLRevenueDescription',
        'GLStockCode',
        'GLStockDescription',
        'ItemGroupCode',
        'ItemGroupDescription',
        'Length',
        'Margin',
        'MeasurementUnit',
        'Modified',
        'Modifier',
        'ModifierFullName',
        'PictureThumbnailUrl',
        'PictureUrl',
        'Quantity',
        'SalesVatCodeDescription',
        'StandardSalesPrice',
        'StatisticalCode',
        'StatisticalNetWeight',
        'StatisticalUnits',
        'StatisticalValue',
        'Stock',
        'UnitDescription',
        'UnitType',
        'Weight',
        'WeightPer',
        'WeightUOM',
        'Width',
    ];

    public const array CREATE_ONLY = [
        'ID',
    ];

    public const ?array FILTERABLE = [
        'ID',
        'Barcode',
        'Class_01',
        'Class_02',
        'Class_03',
        'Class_04',
        'Class_05',
        'Class_06',
        'Class_07',
        'Class_08',
        'Class_09',
        'Class_10',
        'Code',
        'CostPriceNew',
        'Created',
        'Description',
        'EndDate',
        'ExtraDescription',
        'FreeBoolField_01',
        'FreeBoolField_02',
        'FreeBoolField_03',
        'FreeBoolField_04',
        'FreeBoolField_05',
        'FreeDateField_01',
        'FreeDateField_02',
        'FreeDateField_03',
        'FreeDateField_04',
        'FreeDateField_05',
        'FreeNumberField_01',
        'FreeNumberField_02',
        'FreeNumberField_03',
        'FreeNumberField_04',
        'FreeNumberField_05',
        'FreeNumberField_06',
        'FreeNumberField_07',
        'FreeNumberField_08',
        'FreeTextField_01',
        'FreeTextField_02',
        'FreeTextField_03',
        'FreeTextField_04',
        'FreeTextField_05',
        'FreeTextField_06',
        'FreeTextField_07',
        'FreeTextField_08',
        'FreeTextField_09',
        'FreeTextField_10',
        'GLCosts',
        'GLRevenue',
        'GLStock',
        'IsBatchItem',
        'IsFractionAllowedItem',
        'IsMakeItem',
        'IsPurchaseItem',
        'IsSalesItem',
        'IsSerialItem',
        'IsStockItem',
        'IsSubcontractedItem',
        'IsTime',
        'IsWebshopItem',
        'ItemGroup',
        'ItemGroupCode',
        'Modified',
        'NetWeightUnit',
        'SalesVatCode',
        'SearchCode',
        'StartDate',
        'Unit',
    ];
}
