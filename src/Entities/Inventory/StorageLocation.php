<?php

declare(strict_types=1);

namespace Pdik\ExactOnline\Entities\Inventory;

use Carbon\CarbonImmutable;
use Pdik\ExactOnline\Entities\Entity;

/**
 * /api/v1/{division}/inventory/StorageLocations (GET)
 *
 * @see https://start.exactonline.nl/docs/HlpRestAPIResourcesDetails.aspx?name=InventoryStorageLocations
 *
 * @property string|null $ID A guid that is the unique identifier of the storage location
 * @property string|null $Code Code of the storage location
 * @property CarbonImmutable|null $Created Creation date
 * @property string|null $Creator User ID of creator
 * @property string|null $CreatorFullName Name of creator
 * @property string|null $Description Description of the storage location
 * @property int|null $Division Division code
 * @property int|null $Main Indicates if this is the main storage location. There's always exactly one main storage location per warehouse
 * @property CarbonImmutable|null $Modified Last modified date
 * @property string|null $Modifier User ID of modifier
 * @property string|null $ModifierFullName Name of modifier
 * @property int|null $PickSequence Sequence for locations
 * @property string|null $Warehouse Warehouse ID
 * @property string|null $WarehouseCode Warehouse Code
 * @property string|null $WarehouseDescription Description of warehouse
 */
class StorageLocation extends Entity
{
    public const string PATH = 'inventory/StorageLocations';

    public const array METHODS = ['GET'];

    public const ?string SCOPE = 'logistics-inventory';

    public const array TYPES = [
        'ID' => 'guid',
        'Code' => 'string',
        'Created' => 'datetime',
        'Creator' => 'guid',
        'CreatorFullName' => 'string',
        'Description' => 'string',
        'Division' => 'int',
        'Main' => 'int',
        'Modified' => 'datetime',
        'Modifier' => 'guid',
        'ModifierFullName' => 'string',
        'PickSequence' => 'int',
        'Warehouse' => 'guid',
        'WarehouseCode' => 'string',
        'WarehouseDescription' => 'string',
    ];
}
