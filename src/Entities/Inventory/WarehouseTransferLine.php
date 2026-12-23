<?php

declare(strict_types=1);

namespace Pdik\ExactOnline\Entities\Inventory;

use Carbon\CarbonImmutable;
use Pdik\ExactOnline\Entities\Entity;

/**
 * /api/v1/{division}/inventory/WarehouseTransferLines (GET, POST, PUT, DELETE)
 *
 * @see https://start.exactonline.nl/docs/HlpRestAPIResourcesDetails.aspx?name=InventoryWarehouseTransferLines
 *
 * @property string|null $ID Primary key
 * @property list<StockBatchNumber>|null $BatchNumbers The collection of batch numbers that belong to the items included in this warehouse transfer
 * @property CarbonImmutable|null $Created Creation date
 * @property string|null $Creator User ID of creator
 * @property string|null $CreatorFullName Name of creator
 * @property string|null $Description Description
 * @property int|null $Division Division code
 * @property string|null $Item Item ID
 * @property string|null $ItemCode Code of item
 * @property string|null $ItemDescription Description of item
 * @property int|null $LineNumber Line number
 * @property CarbonImmutable|null $Modified Last modified date
 * @property string|null $Modifier User ID of modifier
 * @property string|null $ModifierFullName Name of modifier
 * @property float|null $Quantity Quantity of transfer
 * @property list<StockSerialNumber>|null $SerialNumbers The collection of serial numbers that belong to the items included in this warehouse transfer
 * @property string|null $StorageLocationFrom ID of storage location to transfer item from (Professional and Premium Only)
 * @property string|null $StorageLocationFromCode Code of storage location to transfer item from
 * @property string|null $StorageLocationFromDescription Description of storage location to transfer item from
 * @property int|null $StorageLocationFromLocationSequence Location sequence of storage location to transfer item from (Premium Only)
 * @property string|null $StorageLocationTo ID of storage location to transfer item to (Professional and Premium Only)
 * @property string|null $StorageLocationToCode Code of storage location to transfer item to
 * @property string|null $StorageLocationToDescription Description of storage location to transfer item to
 * @property int|null $StorageLocationToLocationSequence Location sequence of storage location to transfer item to (Premium Only)
 * @property string|null $TransferID Entry number of the stock transaction
 * @property string|null $UnitCode The standard unit code of this item
 * @property string|null $UnitDescription Description of item's unit
 */
class WarehouseTransferLine extends Entity
{
    public const string PATH = 'inventory/WarehouseTransferLines';

    public const array METHODS = ['GET', 'POST', 'PUT', 'DELETE'];

    public const ?string SCOPE = 'logistics-inventory';

    public const array TYPES = [
        'ID' => 'guid',
        'Created' => 'datetime',
        'Creator' => 'guid',
        'CreatorFullName' => 'string',
        'Description' => 'string',
        'Division' => 'int',
        'Item' => 'guid',
        'ItemCode' => 'string',
        'ItemDescription' => 'string',
        'LineNumber' => 'int',
        'Modified' => 'datetime',
        'Modifier' => 'guid',
        'ModifierFullName' => 'string',
        'Quantity' => 'float',
        'StorageLocationFrom' => 'guid',
        'StorageLocationFromCode' => 'string',
        'StorageLocationFromDescription' => 'string',
        'StorageLocationFromLocationSequence' => 'int',
        'StorageLocationTo' => 'guid',
        'StorageLocationToCode' => 'string',
        'StorageLocationToDescription' => 'string',
        'StorageLocationToLocationSequence' => 'int',
        'TransferID' => 'guid',
        'UnitCode' => 'string',
        'UnitDescription' => 'string',
    ];

    public const array RELATIONS = [
        'BatchNumbers' => StockBatchNumber::class,
        'SerialNumbers' => StockSerialNumber::class,
    ];

    public const array REQUIRED = [
        'Item',
        'Quantity',
        'TransferID',
    ];

    public const array READ_ONLY = [
        'Created',
        'Creator',
        'CreatorFullName',
        'Division',
        'ItemCode',
        'ItemDescription',
        'LineNumber',
        'Modified',
        'Modifier',
        'ModifierFullName',
        'StorageLocationFromCode',
        'StorageLocationFromDescription',
        'StorageLocationFromLocationSequence',
        'StorageLocationToCode',
        'StorageLocationToDescription',
        'StorageLocationToLocationSequence',
        'UnitCode',
        'UnitDescription',
    ];

    public const array CREATE_ONLY = [
        'ID',
        'BatchNumbers',
        'SerialNumbers',
    ];
}
