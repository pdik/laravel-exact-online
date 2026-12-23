<?php

declare(strict_types=1);

namespace Pdik\ExactOnline\Entities\Inventory;

use Carbon\CarbonImmutable;
use Pdik\ExactOnline\Entities\Entity;

/**
 * /api/v1/{division}/inventory/ItemWarehouses (GET, POST, PUT, DELETE)
 *
 * @see https://start.exactonline.nl/docs/HlpRestAPIResourcesDetails.aspx?name=InventoryItemWarehouses
 *
 * @property string|null $ID A guid that is the unique identifier of the linkage between item and warehouse
 * @property int|null $CountingCycle Indicates the number of days for next cycle count.
 * @property CarbonImmutable|null $Created Creation date
 * @property string|null $Creator User ID of creator
 * @property string|null $CreatorFullName Name of creator
 * @property float|null $CurrentStock Quantity that is currently in stock, included the stock committed to sales order
 * @property string|null $DefaultStorageLocation This is a default storage location
 * @property string|null $DefaultStorageLocationCode Default storage location's code
 * @property string|null $DefaultStorageLocationDescription Default storage location's description
 * @property int|null $Division Division code
 * @property string|null $Item Item ID
 * @property string|null $ItemCode Code of item
 * @property string|null $ItemDescription Description of item
 * @property CarbonImmutable|null $ItemEndDate Together with ItemStartDate this determines if the item is active
 * @property bool|null $ItemIsFractionAllowedItem Indicates if fractions (for example 0.35) are allowed for quantities of this item
 * @property bool|null $ItemIsStockItem Indicates if this is a stock item
 * @property CarbonImmutable|null $ItemStartDate Together with ItemEndDate this determines if the item is active
 * @property string|null $ItemUnit The standard unit code of this item
 * @property string|null $ItemUnitDescription Description of item's unit
 * @property float|null $MaximumStock Maximum quantity of items that you want in warehouse
 * @property CarbonImmutable|null $Modified Last modified date
 * @property string|null $Modifier User ID of modifier
 * @property string|null $ModifierFullName Name of modifier
 * @property int|null $OrderPolicy Order Policy options: 1-Lot for lot, 2-Fixed order quantity, 3-Min / Max, 4-Order
 * @property int|null $Period Period that work together with replenishment in MRP
 * @property float|null $PlannedStockIn The quantity still open to be received based on i.e. purchase orders and assembly orders.
 * @property float|null $PlannedStockOut The quantity still open to be delivered based on i.e. sales orders and assembly orders.
 * @property string|null $PlanningDetailsUrl URL of the stock planning details of this record
 * @property float|null $ProjectedStock The quantity of stock projected given all planned future stock changes
 * @property float|null $ReorderPoint Quantity of items as an indication of when you need to reorder more stock for the warehouse
 * @property float|null $ReorderQuantity Reorder quantity that work together with replenishment in MRP
 * @property int|null $ReplenishmentType Replenishment options: 1-Purchase, 2-Assemble, 3-Make, 4-Transfer, 5-No replenishment advice
 * @property float|null $ReservedStock The quantity in a back to back order process which is already received from the purchase order, but not yet delivered for the sales order.
 * @property float|null $SafetyStock Minimum quantity of items you must have in stock
 * @property int|null $StorageLocationSequenceNumber Sequence number of the item (Premium Only)
 * @property string|null $StorageLocationUrl URL pointing to details of which storage locations this ItemWarehouse's stock is located
 * @property string|null $Warehouse Warehouse ID
 * @property string|null $WarehouseCode Code of warehouse
 * @property string|null $WarehouseDescription Description of warehouse
 */
class ItemWarehouse extends Entity
{
    public const string PATH = 'inventory/ItemWarehouses';

    public const array METHODS = ['GET', 'POST', 'PUT', 'DELETE'];

    public const ?string SCOPE = 'logistics-inventory';

    public const array TYPES = [
        'ID' => 'guid',
        'CountingCycle' => 'int',
        'Created' => 'datetime',
        'Creator' => 'guid',
        'CreatorFullName' => 'string',
        'CurrentStock' => 'float',
        'DefaultStorageLocation' => 'guid',
        'DefaultStorageLocationCode' => 'string',
        'DefaultStorageLocationDescription' => 'string',
        'Division' => 'int',
        'Item' => 'guid',
        'ItemCode' => 'string',
        'ItemDescription' => 'string',
        'ItemEndDate' => 'datetime',
        'ItemIsFractionAllowedItem' => 'bool',
        'ItemIsStockItem' => 'bool',
        'ItemStartDate' => 'datetime',
        'ItemUnit' => 'string',
        'ItemUnitDescription' => 'string',
        'MaximumStock' => 'float',
        'Modified' => 'datetime',
        'Modifier' => 'guid',
        'ModifierFullName' => 'string',
        'OrderPolicy' => 'int',
        'Period' => 'int',
        'PlannedStockIn' => 'float',
        'PlannedStockOut' => 'float',
        'PlanningDetailsUrl' => 'string',
        'ProjectedStock' => 'float',
        'ReorderPoint' => 'float',
        'ReorderQuantity' => 'float',
        'ReplenishmentType' => 'int',
        'ReservedStock' => 'float',
        'SafetyStock' => 'float',
        'StorageLocationSequenceNumber' => 'int',
        'StorageLocationUrl' => 'string',
        'Warehouse' => 'guid',
        'WarehouseCode' => 'string',
        'WarehouseDescription' => 'string',
    ];

    public const array REQUIRED = [
        'Item',
        'Warehouse',
    ];

    public const array READ_ONLY = [
        'Created',
        'Creator',
        'CreatorFullName',
        'CurrentStock',
        'DefaultStorageLocationCode',
        'DefaultStorageLocationDescription',
        'Division',
        'ItemCode',
        'ItemDescription',
        'ItemEndDate',
        'ItemIsFractionAllowedItem',
        'ItemIsStockItem',
        'ItemStartDate',
        'ItemUnit',
        'ItemUnitDescription',
        'Modified',
        'Modifier',
        'ModifierFullName',
        'PlannedStockIn',
        'PlannedStockOut',
        'PlanningDetailsUrl',
        'ProjectedStock',
        'ReservedStock',
        'StorageLocationSequenceNumber',
        'StorageLocationUrl',
        'WarehouseCode',
        'WarehouseDescription',
    ];

    public const array CREATE_ONLY = [
        'ID',
    ];
}
