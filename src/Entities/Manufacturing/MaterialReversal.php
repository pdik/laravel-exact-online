<?php

declare(strict_types=1);

namespace Pdik\ExactOnline\Entities\Manufacturing;

use Carbon\CarbonImmutable;
use Pdik\ExactOnline\Entities\Entity;
use Pdik\ExactOnline\Entities\Inventory\StockBatchNumber;
use Pdik\ExactOnline\Entities\Inventory\StockSerialNumber;

/**
 * /api/v1/{division}/manufacturing/MaterialReversals (GET, POST)
 *
 * @see https://start.exactonline.nl/docs/HlpRestAPIResourcesDetails.aspx?name=ManufacturingMaterialReversals
 *
 * @property string|null $ReversalStockTransactionId ID of stock transaction related to this material issue
 * @property list<StockBatchNumber>|null $BatchNumbers Collection of batch numbers
 * @property string|null $CreatedBy ID of creating user
 * @property string|null $CreatedByFullName Name of the creating user
 * @property CarbonImmutable|null $CreatedDate Date this reversal was created
 * @property bool|null $IsBackflush Boolean indicating if this reversal was the result of shop order backflushing, processed during a ShopOrderReversal
 * @property int|null $IsBatch Does the issue reversal's item use batch numbers
 * @property int|null $IsFractionAllowedItem Indicates if fractions (for example 0.35) are allowed for quantities of the material reversal's item
 * @property int|null $IsSerial Does the issue reversal's item use serial numbers
 * @property string|null $Item Item reversed
 * @property string|null $ItemCode Code of item reversed
 * @property string|null $ItemDescription Description of item reversed
 * @property string|null $ItemPictureUrl Picture url of item issued
 * @property string|null $Note Notes logged with this reversal
 * @property string|null $OriginalStockTransactionId ID of the original stock transaction, which was to be reverse
 * @property float|null $Quantity Quantity of this reversal
 * @property list<StockSerialNumber>|null $SerialNumbers Collection of serial numbers
 * @property string|null $ShopOrder ID of shop order reversed from
 * @property string|null $ShopOrderMaterialPlan ID of shop order material plan
 * @property int|null $ShopOrderNumber Number of shop order reversed from
 * @property string|null $StorageLocation ID of storage location reversed to
 * @property string|null $StorageLocationCode Code of storage location reversed to
 * @property string|null $StorageLocationDescription Description of storage location reversed to
 * @property CarbonImmutable|null $TransactionDate Effective date of this reversal
 * @property string|null $Unit Unit of measurement abbreviation of item reversed
 * @property string|null $UnitDescription Unit of measurement of item reversed
 * @property string|null $Warehouse ID of warehouse reversed to
 * @property string|null $WarehouseCode Code of warehouse reversed to
 * @property string|null $WarehouseDescription Description of warehouse reversed to
 */
class MaterialReversal extends Entity
{
    public const string PATH = 'manufacturing/MaterialReversals';

    public const array METHODS = ['GET', 'POST'];

    public const array KEY = ['ReversalStockTransactionId'];

    public const ?string SCOPE = 'manufacturing-production';

    public const array TYPES = [
        'ReversalStockTransactionId' => 'guid',
        'CreatedBy' => 'guid',
        'CreatedByFullName' => 'string',
        'CreatedDate' => 'datetime',
        'IsBackflush' => 'bool',
        'IsBatch' => 'int',
        'IsFractionAllowedItem' => 'int',
        'IsSerial' => 'int',
        'Item' => 'guid',
        'ItemCode' => 'string',
        'ItemDescription' => 'string',
        'ItemPictureUrl' => 'string',
        'Note' => 'string',
        'OriginalStockTransactionId' => 'guid',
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

    public const array RELATIONS = [
        'BatchNumbers' => StockBatchNumber::class,
        'SerialNumbers' => StockSerialNumber::class,
    ];

    public const array REQUIRED = [
        'OriginalStockTransactionId',
        'TransactionDate',
    ];

    public const array READ_ONLY = [
        'ReversalStockTransactionId',
        'CreatedBy',
        'CreatedByFullName',
        'CreatedDate',
        'IsBackflush',
        'IsBatch',
        'IsFractionAllowedItem',
        'IsSerial',
        'Item',
        'ItemCode',
        'ItemDescription',
        'ItemPictureUrl',
        'ShopOrder',
        'ShopOrderMaterialPlan',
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
