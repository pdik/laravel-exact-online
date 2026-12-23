<?php

declare(strict_types=1);

namespace Pdik\ExactOnline\Entities\Inventory;

use Carbon\CarbonImmutable;
use Pdik\ExactOnline\Entities\Entity;

/**
 * /api/v1/{division}/inventory/SerialNumbers (GET)
 *
 * @see https://start.exactonline.nl/docs/HlpRestAPIResourcesDetails.aspx?name=InventorySerialNumbers
 *
 * @property string|null $ID A guid that is the unique identifier of the serial number
 * @property int|null $Available Availability of this serial number
 * @property CarbonImmutable|null $Created Creation date
 * @property string|null $Creator User ID of creator
 * @property string|null $CreatorFullName Name of creator
 * @property string|null $CustomField Custom field endpoint. Provided only for the Exact Online Premium users.
 * @property int|null $Division Division code
 * @property CarbonImmutable|null $EndDate End date of effective period for serial number
 * @property int|null $IsBlocked Boolean value indicating whether or not the serial number is blocked
 * @property string|null $Item Item
 * @property string|null $ItemCode Item code
 * @property string|null $ItemDescription Description of item
 * @property CarbonImmutable|null $Modified Last modified date
 * @property string|null $Modifier User ID of modifier
 * @property string|null $ModifierFullName Name of modifier
 * @property string|null $Remarks Remarks
 * @property string|null $SerialNumber Human readable serial number
 * @property CarbonImmutable|null $StartDate Start date of effective period for serial number
 * @property string|null $StorageLocation ID of storage location where serial number is available
 * @property string|null $StorageLocationCode Code of storage location where serial number is available
 * @property string|null $StorageLocationDescription Description of storage location where serial number is available
 * @property string|null $Warehouse ID of warehouse where serial number is available
 * @property string|null $WarehouseCode Code of warehouse where serial number is available
 * @property string|null $WarehouseDescription Description of warehouse where serial number is available
 */
class SerialNumber extends Entity
{
    public const string PATH = 'inventory/SerialNumbers';

    public const array METHODS = ['GET'];

    public const ?string SCOPE = 'logistics-items';

    public const array TYPES = [
        'ID' => 'guid',
        'Available' => 'int',
        'Created' => 'datetime',
        'Creator' => 'guid',
        'CreatorFullName' => 'string',
        'CustomField' => 'string',
        'Division' => 'int',
        'EndDate' => 'datetime',
        'IsBlocked' => 'int',
        'Item' => 'guid',
        'ItemCode' => 'string',
        'ItemDescription' => 'string',
        'Modified' => 'datetime',
        'Modifier' => 'guid',
        'ModifierFullName' => 'string',
        'Remarks' => 'string',
        'SerialNumber' => 'string',
        'StartDate' => 'datetime',
        'StorageLocation' => 'guid',
        'StorageLocationCode' => 'string',
        'StorageLocationDescription' => 'string',
        'Warehouse' => 'guid',
        'WarehouseCode' => 'string',
        'WarehouseDescription' => 'string',
    ];
}
