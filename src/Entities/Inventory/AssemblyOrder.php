<?php

declare(strict_types=1);

namespace Pdik\ExactOnline\Entities\Inventory;

use Carbon\CarbonImmutable;
use Pdik\ExactOnline\Entities\Entity;

/**
 * /api/v1/{division}/inventory/AssemblyOrders (GET)
 *
 * @see https://start.exactonline.nl/docs/HlpRestAPIResourcesDetails.aspx?name=InventoryAssemblyOrders
 *
 * @property string|null $ID A guid that is the unique identifier of the assembly order
 * @property CarbonImmutable|null $AssemblyDate Planned date for assembly of the item
 * @property string|null $Description Description of assembly order
 * @property int|null $Division Division code
 * @property CarbonImmutable|null $FinishedAssemblyDate Latest finished date for assembly of the item
 * @property float|null $FinishedQuantity Quantity of items that have actually been assembled
 * @property string|null $Item Reference to assembled item
 * @property string|null $ItemCode Assembled item code
 * @property string|null $ItemDescription Description of assembled item
 * @property string|null $Notes Notes of the assembly order
 * @property CarbonImmutable|null $OrderDate Date of the assembly order is initiated
 * @property int|null $OrderNumber Assembly order number
 * @property int|null $OrderStatus Assembly order status: 20 = Open, 30 = Partial, 50 = Complete
 * @property mixed $PartItems Collection of part items for assembly order
 * @property float|null $PlannedQuantity Planned quantity of the item to be assembled
 * @property string|null $StorageLocation Reference to storage location
 * @property string|null $StorageLocationCode Storage location code
 * @property string|null $StorageLocationDescription Storage location description
 * @property int|null $StorageLocationSequenceNumber Sequence number for assembly order (Premium Only)
 * @property int|null $Type Assembly order type: 8060 = Assembly, 8061 = Disassemble
 * @property string|null $Unit The standard unit of the assembled item
 * @property string|null $UnitCode Code of Unit
 * @property string|null $UnitDescription Description of Unit
 * @property string|null $Warehouse Warehouse
 * @property string|null $WarehouseCode Code of Warehouse
 * @property string|null $WarehouseDescription Description of Warehouse
 */
class AssemblyOrder extends Entity
{
    public const string PATH = 'inventory/AssemblyOrders';

    public const array METHODS = ['GET'];

    public const ?string SCOPE = 'manufacturing-production';

    public const array TYPES = [
        'ID' => 'guid',
        'AssemblyDate' => 'datetime',
        'Description' => 'string',
        'Division' => 'int',
        'FinishedAssemblyDate' => 'datetime',
        'FinishedQuantity' => 'float',
        'Item' => 'guid',
        'ItemCode' => 'string',
        'ItemDescription' => 'string',
        'Notes' => 'string',
        'OrderDate' => 'datetime',
        'OrderNumber' => 'int',
        'OrderStatus' => 'int',
        'PartItems' => 'mixed',
        'PlannedQuantity' => 'float',
        'StorageLocation' => 'guid',
        'StorageLocationCode' => 'string',
        'StorageLocationDescription' => 'string',
        'StorageLocationSequenceNumber' => 'int',
        'Type' => 'int',
        'Unit' => 'guid',
        'UnitCode' => 'string',
        'UnitDescription' => 'string',
        'Warehouse' => 'guid',
        'WarehouseCode' => 'string',
        'WarehouseDescription' => 'string',
    ];
}
