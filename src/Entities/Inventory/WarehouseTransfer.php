<?php

declare(strict_types=1);

namespace Pdik\ExactOnline\Entities\Inventory;

use Carbon\CarbonImmutable;
use Pdik\ExactOnline\Entities\Entity;

/**
 * /api/v1/{division}/inventory/WarehouseTransfers (GET, POST, PUT, DELETE)
 *
 * @see https://start.exactonline.nl/docs/HlpRestAPIResourcesDetails.aspx?name=InventoryWarehouseTransfers
 *
 * @property string|null $TransferID Primary key
 * @property CarbonImmutable|null $Created Creation date
 * @property string|null $Creator User ID of creator
 * @property string|null $CreatorFullName Name of creator
 * @property string|null $Description Description
 * @property int|null $Division Division code
 * @property CarbonImmutable|null $EntryDate Entry Date
 * @property CarbonImmutable|null $Modified Last modified date
 * @property string|null $Modifier User ID of modifier
 * @property string|null $ModifierFullName Name of modifier
 * @property CarbonImmutable|null $PlannedDeliveryDate Planned delivery date / Planned transfer date It shows the date the items will be sent for transfer delivery.
 * @property CarbonImmutable|null $PlannedReceiptDate Planned receipt date It shows the date the items will arrive at the warehouse location.
 * @property string|null $Remarks Remarks
 * @property int|null $Source Source of warehouse transfer entry: 1-Manual entry, 2-Import, 3-Transfer advice, 4-Web service
 * @property int|null $Status Warehouse transfer status: 10-Open, 50-Complete
 * @property CarbonImmutable|null $TransferDate Transfer Date of the processed warehouse transfer
 * @property int|null $TransferNumber Transfer Number
 * @property string|null $WarehouseFrom ID of warehouse to transfer item from
 * @property string|null $WarehouseFromCode Code of warehouse to transfer item from
 * @property string|null $WarehouseFromDescription Description of warehouse to transfer item from
 * @property string|null $WarehouseTo ID of warehouse to transfer item to
 * @property string|null $WarehouseToCode Code of warehouse to transfer item to
 * @property string|null $WarehouseToDescription Description of warehouse to transfer item to
 * @property list<WarehouseTransferLine>|null $WarehouseTransferLines Collection of warehouse transfer lines
 */
class WarehouseTransfer extends Entity
{
    public const string PATH = 'inventory/WarehouseTransfers';

    public const array METHODS = ['GET', 'POST', 'PUT', 'DELETE'];

    public const array KEY = ['TransferID'];

    public const ?string SCOPE = 'logistics-inventory';

    public const array TYPES = [
        'TransferID' => 'guid',
        'Created' => 'datetime',
        'Creator' => 'guid',
        'CreatorFullName' => 'string',
        'Description' => 'string',
        'Division' => 'int',
        'EntryDate' => 'datetime',
        'Modified' => 'datetime',
        'Modifier' => 'guid',
        'ModifierFullName' => 'string',
        'PlannedDeliveryDate' => 'datetime',
        'PlannedReceiptDate' => 'datetime',
        'Remarks' => 'string',
        'Source' => 'int',
        'Status' => 'int',
        'TransferDate' => 'datetime',
        'TransferNumber' => 'int',
        'WarehouseFrom' => 'guid',
        'WarehouseFromCode' => 'string',
        'WarehouseFromDescription' => 'string',
        'WarehouseTo' => 'guid',
        'WarehouseToCode' => 'string',
        'WarehouseToDescription' => 'string',
    ];

    public const array RELATIONS = [
        'WarehouseTransferLines' => WarehouseTransferLine::class,
    ];

    public const array REQUIRED = [
        'EntryDate',
        'WarehouseFrom',
        'WarehouseTo',
        'WarehouseTransferLines',
    ];

    public const array READ_ONLY = [
        'Created',
        'Creator',
        'CreatorFullName',
        'Division',
        'Modified',
        'Modifier',
        'ModifierFullName',
        'Source',
        'TransferDate',
        'TransferNumber',
        'WarehouseFromCode',
        'WarehouseFromDescription',
        'WarehouseToCode',
        'WarehouseToDescription',
    ];

    public const array CREATE_ONLY = [
        'TransferID',
        'WarehouseTransferLines',
    ];
}
