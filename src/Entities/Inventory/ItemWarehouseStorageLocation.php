<?php

declare(strict_types=1);

namespace Pdik\ExactOnline\Entities\Inventory;

use Carbon\CarbonImmutable;
use Pdik\ExactOnline\Entities\Entity;

/**
 * /api/v1/{division}/inventory/ItemWarehouseStorageLocations (GET)
 *
 * @see https://start.exactonline.nl/docs/HlpRestAPIResourcesDetails.aspx?name=InventoryItemWarehouseStorageLocations
 *
 * @property string|null $ID Uniquely identifies the item, warehouse, storage location combination
 * @property int|null $IsFractionAllowedItem Does the item allow partial quantities (1.75 meters)
 * @property int|null $IsStockItem Indicates if this is a stock item
 * @property string|null $Item Item
 * @property string|null $ItemCode Code of the item of this stock quantity
 * @property string|null $ItemDescription Description of the item of this stock quantity
 * @property CarbonImmutable|null $ItemEndDate Together with ItemStartDate this determines if the item is active
 * @property CarbonImmutable|null $ItemStartDate Together with ItemEndDate this determines if the item is active
 * @property string|null $ItemUnit Unit of the item
 * @property string|null $ItemUnitDescription Unit description of the item
 * @property float|null $Stock Number of items in stock
 * @property string|null $StorageLocation Storage location of this stock
 * @property string|null $StorageLocationCode Code of the storage location of this stock quantity
 * @property string|null $StorageLocationDescription Description of the storage location of this stock quantity
 * @property int|null $StorageLocationSequenceNumber Sequence number of this stock quantity (Premium Only)
 * @property string|null $Warehouse ID of Warehouse
 * @property string|null $WarehouseCode Code of the warehouse of this stock quantity
 * @property string|null $WarehouseDescription Description of the warehouse of this stock quantity
 */
class ItemWarehouseStorageLocation extends Entity
{
    public const string PATH = 'inventory/ItemWarehouseStorageLocations';

    public const array METHODS = ['GET'];

    public const ?string SCOPE = 'logistics-inventory';

    public const array TYPES = [
        'ID' => 'guid',
        'IsFractionAllowedItem' => 'int',
        'IsStockItem' => 'int',
        'Item' => 'guid',
        'ItemCode' => 'string',
        'ItemDescription' => 'string',
        'ItemEndDate' => 'datetime',
        'ItemStartDate' => 'datetime',
        'ItemUnit' => 'string',
        'ItemUnitDescription' => 'string',
        'Stock' => 'float',
        'StorageLocation' => 'guid',
        'StorageLocationCode' => 'string',
        'StorageLocationDescription' => 'string',
        'StorageLocationSequenceNumber' => 'int',
        'Warehouse' => 'guid',
        'WarehouseCode' => 'string',
        'WarehouseDescription' => 'string',
    ];
}
