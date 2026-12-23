<?php

declare(strict_types=1);

namespace Pdik\ExactOnline\Entities\Inventory;

use Carbon\CarbonImmutable;
use Pdik\ExactOnline\Entities\Entity;

/**
 * /api/v1/{division}/inventory/Warehouses (GET, POST, PUT, DELETE)
 *
 * @see https://start.exactonline.nl/docs/HlpRestAPIResourcesDetails.aspx?name=InventoryWarehouses
 *
 * @property string|null $ID A guid that is the unique identifier of the warehouse
 * @property string|null $Code Code of the warehouse
 * @property CarbonImmutable|null $Created Creation date
 * @property string|null $Creator User ID of creator
 * @property string|null $CreatorFullName Name of creator
 * @property string|null $DefaultStorageLocation The default storage location of this warehouse. Warehouses can have a default storage location in packages Manufacturing Professional & Prem...
 * @property string|null $DefaultStorageLocationCode Default storage location's code
 * @property string|null $DefaultStorageLocationDescription Default storage location's description
 * @property string|null $Description The description of the warehouse
 * @property int|null $Division Division code
 * @property string|null $EMail Email address
 * @property int|null $Main Indicates if this is the main warehouse. There's always exactly one main warehouse per administration
 * @property string|null $ManagerUser User reponsible for the warehouse
 * @property CarbonImmutable|null $Modified Last modified date
 * @property string|null $Modifier User ID of modifier
 * @property string|null $ModifierFullName Name of modifier
 * @property int|null $UseStorageLocations Indicates if this warehouse is using storage locations. The storage locations will not be removed when when this is deactivated
 */
class Warehouse extends Entity
{
    public const string PATH = 'inventory/Warehouses';

    public const array METHODS = ['GET', 'POST', 'PUT', 'DELETE'];

    public const ?string SCOPE = 'logistics-inventory';

    public const array TYPES = [
        'ID' => 'guid',
        'Code' => 'string',
        'Created' => 'datetime',
        'Creator' => 'guid',
        'CreatorFullName' => 'string',
        'DefaultStorageLocation' => 'guid',
        'DefaultStorageLocationCode' => 'string',
        'DefaultStorageLocationDescription' => 'string',
        'Description' => 'string',
        'Division' => 'int',
        'EMail' => 'string',
        'Main' => 'int',
        'ManagerUser' => 'guid',
        'Modified' => 'datetime',
        'Modifier' => 'guid',
        'ModifierFullName' => 'string',
        'UseStorageLocations' => 'int',
    ];

    public const array READ_ONLY = [
        'Created',
        'Creator',
        'CreatorFullName',
        'DefaultStorageLocation',
        'DefaultStorageLocationCode',
        'DefaultStorageLocationDescription',
        'Division',
        'Modified',
        'Modifier',
        'ModifierFullName',
    ];

    public const array CREATE_ONLY = [
        'ID',
    ];
}
