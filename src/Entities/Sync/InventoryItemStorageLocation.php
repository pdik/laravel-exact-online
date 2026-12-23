<?php

declare(strict_types=1);

namespace Pdik\ExactOnline\Entities\Sync;

use Carbon\CarbonImmutable;
use Pdik\ExactOnline\Entities\Entity;

/**
 * /api/v1/{division}/sync/Inventory/ItemStorageLocations (GET)
 *
 * @see https://start.exactonline.nl/docs/HlpRestAPIResourcesDetails.aspx?name=SyncInventoryItemStorageLocations
 *
 * @property int|null $Timestamp Timestamp
 * @property CarbonImmutable|null $Created Creation date
 * @property string|null $Creator User ID of creator
 * @property string|null $CreatorFullName Name of creator
 * @property int|null $Division Division code
 * @property string|null $ID A guid that is the unique identifier of the linkage between item and warehouse
 * @property string|null $Item Item ID
 * @property string|null $ItemCode Code of item
 * @property string|null $ItemDescription Description of item
 * @property float|null $MaximumStock Maximum quantity of items that you want in warehouse
 * @property float|null $MinimumStock Minimum quantity of items that you want in warehouse
 * @property CarbonImmutable|null $Modified Last modified date
 * @property string|null $Modifier User ID of modifier
 * @property string|null $ModifierFullName Name of modifier
 * @property string|null $StorageLocation This is a storage location
 * @property string|null $StorageLocationCode Storage location's code
 * @property string|null $StorageLocationDescription Storage location's description
 * @property int|null $Type Item storage location type options: 1-Pick location, 2-Bulk location
 * @property string|null $Warehouse Warehouse ID
 * @property string|null $WarehouseCode Code of warehouse
 * @property string|null $WarehouseDescription Description of warehouse
 */
class InventoryItemStorageLocation extends Entity
{
    public const string PATH = 'sync/Inventory/ItemStorageLocations';

    public const array METHODS = ['GET'];

    public const array KEY = ['Timestamp'];

    public const ?string SCOPE = 'logistics-inventory';

    public const array TYPES = [
        'Timestamp' => 'int64',
        'Created' => 'datetime',
        'Creator' => 'guid',
        'CreatorFullName' => 'string',
        'Division' => 'int',
        'ID' => 'guid',
        'Item' => 'guid',
        'ItemCode' => 'string',
        'ItemDescription' => 'string',
        'MaximumStock' => 'float',
        'MinimumStock' => 'float',
        'Modified' => 'datetime',
        'Modifier' => 'guid',
        'ModifierFullName' => 'string',
        'StorageLocation' => 'guid',
        'StorageLocationCode' => 'string',
        'StorageLocationDescription' => 'string',
        'Type' => 'int',
        'Warehouse' => 'guid',
        'WarehouseCode' => 'string',
        'WarehouseDescription' => 'string',
    ];
}
