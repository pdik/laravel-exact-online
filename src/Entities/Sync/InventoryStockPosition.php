<?php

declare(strict_types=1);

namespace Pdik\ExactOnline\Entities\Sync;

use Pdik\ExactOnline\Entities\Entity;

/**
 * /api/v1/{division}/sync/Inventory/StockPositions (GET)
 *
 * @see https://start.exactonline.nl/docs/HlpRestAPIResourcesDetails.aspx?name=SyncInventoryStockPositions
 *
 * @property int|null $Timestamp Timestamp
 * @property float|null $CurrentStock Number of items in stock
 * @property int|null $Division Division code
 * @property float|null $FreeStock Quantity of available stock
 * @property string|null $ID Primary Key
 * @property string|null $ItemCode Code of the item
 * @property string|null $ItemDescription Description of the item
 * @property string|null $ItemId A guid that is the unique identifier of the item
 * @property float|null $PlanningIn Number of items that are planned to come in
 * @property float|null $PlanningOut Number of items that are planned to go out
 * @property float|null $ProjectedStock The quantity of stock projected given all planned future stock changes
 * @property float|null $ReorderPoint Quantity of items as an indication of when you need to reorder more stock for the warehouse
 * @property float|null $ReservedStock Stock stored in the warehouse that is already reserved
 * @property string|null $UnitCode Code of item unit
 * @property string|null $UnitDescription Description of the item unit
 * @property string|null $Warehouse A guid that is the unique identifier of the warehouse
 * @property string|null $WarehouseCode Code of warehouse
 * @property string|null $WarehouseDescription Description of warehouse
 */
class InventoryStockPosition extends Entity
{
    public const string PATH = 'sync/Inventory/StockPositions';

    public const array METHODS = ['GET'];

    public const array KEY = ['Timestamp'];

    public const ?string SCOPE = 'logistics-inventory';

    public const array TYPES = [
        'Timestamp' => 'int64',
        'CurrentStock' => 'float',
        'Division' => 'int',
        'FreeStock' => 'float',
        'ID' => 'guid',
        'ItemCode' => 'string',
        'ItemDescription' => 'string',
        'ItemId' => 'guid',
        'PlanningIn' => 'float',
        'PlanningOut' => 'float',
        'ProjectedStock' => 'float',
        'ReorderPoint' => 'float',
        'ReservedStock' => 'float',
        'UnitCode' => 'string',
        'UnitDescription' => 'string',
        'Warehouse' => 'guid',
        'WarehouseCode' => 'string',
        'WarehouseDescription' => 'string',
    ];
}
