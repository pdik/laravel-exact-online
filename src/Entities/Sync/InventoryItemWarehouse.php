<?php

declare(strict_types=1);

namespace Pdik\ExactOnline\Entities\Sync;

use Carbon\CarbonImmutable;
use Pdik\ExactOnline\Entities\Entity;

/**
 * /api/v1/{division}/sync/Inventory/ItemWarehouses (GET)
 *
 * @see https://start.exactonline.nl/docs/HlpRestAPIResourcesDetails.aspx?name=SyncInventoryItemWarehouses
 *
 * @property int|null $Timestamp Timestamp
 * @property int|null $CountingCycle Indicates the number of days for next cycle count.
 * @property CarbonImmutable|null $Created Creation date
 * @property string|null $Creator User ID of creator
 * @property string|null $CreatorFullName Name of creator
 * @property string|null $DefaultStorageLocation This is a default storage location
 * @property string|null $DefaultStorageLocationCode Default storage location's code
 * @property string|null $DefaultStorageLocationDescription Default storage location's description
 * @property int|null $Division Division code
 * @property string|null $ID A guid that is the unique identifier of the linkage between item and warehouse
 * @property string|null $Item Item ID
 * @property string|null $ItemCode Code of item
 * @property string|null $ItemDescription Description of item
 * @property float|null $MaximumStock Maximum quantity of items that you want in warehouse
 * @property CarbonImmutable|null $Modified Last modified date
 * @property string|null $Modifier User ID of modifier
 * @property string|null $ModifierFullName Name of modifier
 * @property int|null $OrderPolicy Order Policy options: 1-Lot for lot, 2-Fixed order quantity, 3-Min / Max, 4-Order
 * @property int|null $Period Period that work together with replenishment in MRP
 * @property float|null $ReorderPoint Quantity of items as an indication of when you need to reorder more stock for the warehouse
 * @property float|null $ReorderQuantity Reorder quantity that work together with replenishment in MRP
 * @property int|null $ReplenishmentType Replenishment options: 1-Purchase, 2-Assemble, 3-Make, 4-Transfer, 5-No replenishment advice
 * @property float|null $ReservedStock The quantity in a back to back order process which is already received from the purchase order, but not yet delivered for the sales order.
 * @property float|null $SafetyStock Minimum quantity of items you must have in stock
 * @property int|null $StorageLocationSequenceNumber Sequence number of the item (Premium Only)
 * @property string|null $Warehouse Warehouse ID
 * @property string|null $WarehouseCode Code of warehouse
 * @property string|null $WarehouseDescription Description of warehouse
 */
class InventoryItemWarehouse extends Entity
{
    public const string PATH = 'sync/Inventory/ItemWarehouses';

    public const array METHODS = ['GET'];

    public const array KEY = ['Timestamp'];

    public const ?string SCOPE = 'logistics-inventory';

    public const array TYPES = [
        'Timestamp' => 'int64',
        'CountingCycle' => 'int',
        'Created' => 'datetime',
        'Creator' => 'guid',
        'CreatorFullName' => 'string',
        'DefaultStorageLocation' => 'guid',
        'DefaultStorageLocationCode' => 'string',
        'DefaultStorageLocationDescription' => 'string',
        'Division' => 'int',
        'ID' => 'guid',
        'Item' => 'guid',
        'ItemCode' => 'string',
        'ItemDescription' => 'string',
        'MaximumStock' => 'float',
        'Modified' => 'datetime',
        'Modifier' => 'guid',
        'ModifierFullName' => 'string',
        'OrderPolicy' => 'int',
        'Period' => 'int',
        'ReorderPoint' => 'float',
        'ReorderQuantity' => 'float',
        'ReplenishmentType' => 'int',
        'ReservedStock' => 'float',
        'SafetyStock' => 'float',
        'StorageLocationSequenceNumber' => 'int',
        'Warehouse' => 'guid',
        'WarehouseCode' => 'string',
        'WarehouseDescription' => 'string',
    ];
}
