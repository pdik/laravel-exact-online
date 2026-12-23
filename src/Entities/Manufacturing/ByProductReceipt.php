<?php

declare(strict_types=1);

namespace Pdik\ExactOnline\Entities\Manufacturing;

use Carbon\CarbonImmutable;
use Pdik\ExactOnline\Entities\Entity;

/**
 * /api/v1/{division}/manufacturing/ByProductReceipts (GET, POST)
 *
 * @see https://start.exactonline.nl/docs/HlpRestAPIResourcesDetails.aspx?name=ManufacturingByProductReceipts
 *
 * @property string|null $StockTransactionId ID of stock transaction related to this by-product finish
 * @property string|null $CreatedBy ID of creating user
 * @property string|null $CreatedByFullName Name of the creating user
 * @property CarbonImmutable|null $CreatedDate Date this by-product finish was created
 * @property string|null $DraftStockTransactionID Serial or batch numbers are reserved prior to a POST to ByProductReceipts. This DraftStockTransactionID represents the group of serial or ba...
 * @property bool|null $HasReversibleQuantity Indicates if this ByProductReceipt has a quantity eligible to be reversed via ByProductReversals
 * @property bool|null $IsBackflush Boolean indicating if this by-product finish was the result of shop order backflushing
 * @property int|null $IsBatch Does the ByProductReceipt's item use batch numbers
 * @property int|null $IsFractionAllowedItem Indicates if fractions (for example 0.35) are allowed for quantities of the ByProductReceipt's item
 * @property int|null $IsSerial Does the ByProductReceipt's item use serial numbers
 * @property string|null $Item ID of by-product item
 * @property string|null $ItemCode Code of by-product item
 * @property string|null $ItemDescription Description of by-product item
 * @property string|null $ItemPictureUrl Picture url of by-product item
 * @property float|null $Quantity Quantity of this by-product finish
 * @property string|null $ShopOrder ID of shop order, which produced the by-product
 * @property string|null $ShopOrderMaterialPlan ID of the shop order material plan for this by-product
 * @property int|null $ShopOrderNumber Number of shop order, which produced the by-product
 * @property string|null $StorageLocation ID of storage location finished to
 * @property string|null $StorageLocationCode Code of storage location finished to
 * @property string|null $StorageLocationDescription Description of storage location finished to
 * @property CarbonImmutable|null $TransactionDate Effective date of this by-product finish
 * @property string|null $Unit Unit of measurement abbreviation of by-product item
 * @property string|null $UnitDescription Unit of measurement of by-product item
 * @property string|null $Warehouse ID of warehouse finished to
 * @property string|null $WarehouseCode Code of warehouse finished to
 * @property string|null $WarehouseDescription Description of warehouse finished to
 */
class ByProductReceipt extends Entity
{
    public const string PATH = 'manufacturing/ByProductReceipts';

    public const array METHODS = ['GET', 'POST'];

    public const array KEY = ['StockTransactionId'];

    public const ?string SCOPE = 'manufacturing-production';

    public const array TYPES = [
        'StockTransactionId' => 'guid',
        'CreatedBy' => 'guid',
        'CreatedByFullName' => 'string',
        'CreatedDate' => 'datetime',
        'DraftStockTransactionID' => 'guid',
        'HasReversibleQuantity' => 'bool',
        'IsBackflush' => 'bool',
        'IsBatch' => 'int',
        'IsFractionAllowedItem' => 'int',
        'IsSerial' => 'int',
        'Item' => 'guid',
        'ItemCode' => 'string',
        'ItemDescription' => 'string',
        'ItemPictureUrl' => 'string',
        'Quantity' => 'float',
        'ShopOrder' => 'guid',
        'ShopOrderMaterialPlan' => 'guid',
        'ShopOrderNumber' => 'int',
        'StorageLocation' => 'guid',
        'StorageLocationCode' => 'string',
        'StorageLocationDescription' => 'string',
        'TransactionDate' => 'datetime',
        'Unit' => 'string',
        'UnitDescription' => 'string',
        'Warehouse' => 'guid',
        'WarehouseCode' => 'string',
        'WarehouseDescription' => 'string',
    ];

    public const array REQUIRED = [
        'Quantity',
        'ShopOrderMaterialPlan',
        'TransactionDate',
    ];

    public const array READ_ONLY = [
        'StockTransactionId',
        'CreatedBy',
        'CreatedByFullName',
        'CreatedDate',
        'HasReversibleQuantity',
        'IsBackflush',
        'IsBatch',
        'IsFractionAllowedItem',
        'IsSerial',
        'Item',
        'ItemCode',
        'ItemDescription',
        'ItemPictureUrl',
        'ShopOrder',
        'ShopOrderNumber',
        'StorageLocationCode',
        'StorageLocationDescription',
        'Unit',
        'UnitDescription',
        'Warehouse',
        'WarehouseCode',
        'WarehouseDescription',
    ];
}
