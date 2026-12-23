<?php

declare(strict_types=1);

namespace Pdik\ExactOnline\Entities\Sync;

use Pdik\ExactOnline\Entities\Entity;

/**
 * /api/v1/{division}/sync/Inventory/StorageLocationStockPositions (GET)
 *
 * @see https://start.exactonline.nl/docs/HlpRestAPIResourcesDetails.aspx?name=SyncInventoryStorageLocationStockPositions
 *
 * @property int|null $Timestamp Timestamp
 * @property int|null $Division Division code
 * @property string|null $ID Primary key
 * @property string|null $Item Item
 * @property string|null $ItemCode Code of the item
 * @property string|null $ItemDescription Description of the item
 * @property float|null $QuantityToPicked To pick quantity
 * @property float|null $ReservedPick To pick quantity with SerialBatch reserved
 * @property float|null $SerialBatchReservedStock Reserved serial batch stock
 * @property float|null $Stock Stock
 * @property string|null $StorageLocation Storage location
 * @property string|null $StorageLocationCode Code of the storage location
 * @property string|null $StorageLocationDescription Description of the storage location
 * @property string|null $UnitCode Code of the unit for the item
 * @property string|null $UnitDescription Description of the unit for the item
 * @property string|null $Warehouse Warehouse
 * @property string|null $WarehouseCode Code of the warehouse
 * @property string|null $WarehouseDescription Description of the warehouse
 */
class InventoryStorageLocationStockPosition extends Entity
{
    public const string PATH = 'sync/Inventory/StorageLocationStockPositions';

    public const array METHODS = ['GET'];

    public const array KEY = ['Timestamp'];

    public const ?string SCOPE = 'logistics-inventory';

    public const array TYPES = [
        'Timestamp' => 'int64',
        'Division' => 'int',
        'ID' => 'guid',
        'Item' => 'guid',
        'ItemCode' => 'string',
        'ItemDescription' => 'string',
        'QuantityToPicked' => 'float',
        'ReservedPick' => 'float',
        'SerialBatchReservedStock' => 'float',
        'Stock' => 'float',
        'StorageLocation' => 'guid',
        'StorageLocationCode' => 'string',
        'StorageLocationDescription' => 'string',
        'UnitCode' => 'string',
        'UnitDescription' => 'string',
        'Warehouse' => 'guid',
        'WarehouseCode' => 'string',
        'WarehouseDescription' => 'string',
    ];
}
