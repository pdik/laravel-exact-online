<?php

declare(strict_types=1);

namespace Pdik\ExactOnline\Entities\Inventory;

use Carbon\CarbonImmutable;
use Pdik\ExactOnline\Entities\Entity;

/**
 * /api/v1/{division}/inventory/StockCounts (GET, POST, PUT, DELETE)
 *
 * @see https://start.exactonline.nl/docs/HlpRestAPIResourcesDetails.aspx?name=InventoryStockCounts
 *
 * @property string|null $StockCountID Primary key
 * @property CarbonImmutable|null $Created Creation date
 * @property string|null $Creator User ID of creator
 * @property string|null $CreatorFullName Name of creator
 * @property string|null $Description Description of the stock count
 * @property int|null $Division Division code
 * @property int|null $EntryNumber Entry number of the stock transaction
 * @property CarbonImmutable|null $Modified Last modified date
 * @property string|null $Modifier User ID of modifier
 * @property string|null $ModifierFullName Name of modifier
 * @property string|null $OffsetGLInventory Offset GL account of inventory
 * @property string|null $OffsetGLInventoryCode GLAccount code
 * @property string|null $OffsetGLInventoryDescription GLAccount description
 * @property int|null $Source Source of stock count entry: 1-Manual entry, 2-Import, 3-Stock count, 4-Web service
 * @property int|null $Status Stock count status: 12-Draft, 21-Processed
 * @property CarbonImmutable|null $StockCountDate Stock count date
 * @property list<StockCountLine>|null $StockCountLines Collection of stock count lines
 * @property int|null $StockCountNumber Human readable id of the stock count
 * @property string|null $Warehouse Warehouse
 * @property string|null $WarehouseCode Code of Warehouse
 * @property string|null $WarehouseDescription Description of Warehouse
 */
class StockCount extends Entity
{
    public const string PATH = 'inventory/StockCounts';

    public const array METHODS = ['GET', 'POST', 'PUT', 'DELETE'];

    public const array KEY = ['StockCountID'];

    public const ?string SCOPE = 'logistics-inventory';

    public const array TYPES = [
        'StockCountID' => 'guid',
        'Created' => 'datetime',
        'Creator' => 'guid',
        'CreatorFullName' => 'string',
        'Description' => 'string',
        'Division' => 'int',
        'EntryNumber' => 'int',
        'Modified' => 'datetime',
        'Modifier' => 'guid',
        'ModifierFullName' => 'string',
        'OffsetGLInventory' => 'guid',
        'OffsetGLInventoryCode' => 'string',
        'OffsetGLInventoryDescription' => 'string',
        'Source' => 'int',
        'Status' => 'int',
        'StockCountDate' => 'datetime',
        'StockCountNumber' => 'int',
        'Warehouse' => 'guid',
        'WarehouseCode' => 'string',
        'WarehouseDescription' => 'string',
    ];

    public const array RELATIONS = [
        'StockCountLines' => StockCountLine::class,
    ];

    public const array REQUIRED = [
        'StockCountDate',
        'StockCountLines',
        'Warehouse',
    ];

    public const array READ_ONLY = [
        'Created',
        'Creator',
        'CreatorFullName',
        'Division',
        'EntryNumber',
        'Modified',
        'Modifier',
        'ModifierFullName',
        'OffsetGLInventoryCode',
        'OffsetGLInventoryDescription',
        'Source',
        'StockCountNumber',
        'WarehouseCode',
        'WarehouseDescription',
    ];

    public const array CREATE_ONLY = [
        'StockCountID',
        'StockCountLines',
    ];
}
