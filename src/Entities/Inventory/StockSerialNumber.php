<?php

declare(strict_types=1);

namespace Pdik\ExactOnline\Entities\Inventory;

use Carbon\CarbonImmutable;
use Pdik\ExactOnline\Entities\Entity;

/**
 * /api/v1/{division}/inventory/StockSerialNumbers (GET, POST, PUT, DELETE)
 *
 * @see https://start.exactonline.nl/docs/HlpRestAPIResourcesDetails.aspx?name=InventoryStockSerialNumbers
 *
 * @property string|null $ID Primary key
 * @property CarbonImmutable|null $Created Creation date
 * @property string|null $Creator User ID of creator
 * @property string|null $CreatorFullName Name of creator
 * @property int|null $Division Division code
 * @property string|null $DraftStockTransactionID ID representing a group of serial or batch number being reserved for use in a subsequent stock transaction
 * @property CarbonImmutable|null $EndDate End date of effective period for serial or batch number
 * @property int|null $IsBlocked Boolean value indicating whether or not the serial or batch number is blocked
 * @property int|null $IsDraft Boolean value indicating if this serial or batch number is being reserved
 * @property string|null $Item Item
 * @property string|null $ItemCode Item code
 * @property string|null $ItemDescription Description of item
 * @property CarbonImmutable|null $Modified Last modified date
 * @property string|null $Modifier User ID of modifier
 * @property string|null $ModifierFullName Name of modifier
 * @property string|null $ParentID The main item’s serial number ID, which should be linked to the issued part’s item serial number for the shop order.
 * @property string|null $PickOrderLine ID of pick order entry in which this serial or batch number was used.
 * @property string|null $Remarks Remarks
 * @property string|null $SalesOrderLine ID of sales order in which this serial or batch number was reserved. Provided only for the Exact Online Premium users.
 * @property string|null $SalesReturnLine ID of sales return entry in which this serial or batch number was used
 * @property string|null $SerialNumber Human readable serial number
 * @property string|null $SerialNumberID Serial number ID
 * @property CarbonImmutable|null $StartDate Start date of effective period for serial number
 * @property string|null $StockCountLine ID of stock count entry
 * @property string|null $StockTransactionID ID of the stock transaction in which this serial or batch number was used
 * @property int|null $StockTransactionType Type of stock transaction associated with this serial or batch number. Available values: 10 = Opening balance 120 = Goods delivery 121 = Sal...
 * @property string|null $StorageLocation Storage location which this serial or batch number is entering or leaving
 * @property string|null $StorageLocationCode Code of the storage location which this serial or batch number is entering or leaving
 * @property string|null $StorageLocationDescription Description of the storage location which this serial or batch number is entering or leaving
 * @property string|null $Warehouse Warehouse which this serial or batch number is entering or leaving
 * @property string|null $WarehouseCode Code of the warehouse which this serial or batch number is entering or leaving
 * @property string|null $WarehouseDescription Description of the warehouse which this serial or batch number is entering or leaving
 * @property string|null $WarehouseTransferLine ID of warehouse transfer associated with this serial or batch number.
 */
class StockSerialNumber extends Entity
{
    public const string PATH = 'inventory/StockSerialNumbers';

    public const array METHODS = ['GET', 'POST', 'PUT', 'DELETE'];

    public const ?string SCOPE = 'logistics-inventory sales-orders purchase-orders';

    public const array TYPES = [
        'ID' => 'guid',
        'Created' => 'datetime',
        'Creator' => 'guid',
        'CreatorFullName' => 'string',
        'Division' => 'int',
        'DraftStockTransactionID' => 'guid',
        'EndDate' => 'datetime',
        'IsBlocked' => 'int',
        'IsDraft' => 'int',
        'Item' => 'guid',
        'ItemCode' => 'string',
        'ItemDescription' => 'string',
        'Modified' => 'datetime',
        'Modifier' => 'guid',
        'ModifierFullName' => 'string',
        'ParentID' => 'guid',
        'PickOrderLine' => 'guid',
        'Remarks' => 'string',
        'SalesOrderLine' => 'guid',
        'SalesReturnLine' => 'guid',
        'SerialNumber' => 'string',
        'SerialNumberID' => 'guid',
        'StartDate' => 'datetime',
        'StockCountLine' => 'guid',
        'StockTransactionID' => 'guid',
        'StockTransactionType' => 'int',
        'StorageLocation' => 'guid',
        'StorageLocationCode' => 'string',
        'StorageLocationDescription' => 'string',
        'Warehouse' => 'guid',
        'WarehouseCode' => 'string',
        'WarehouseDescription' => 'string',
        'WarehouseTransferLine' => 'guid',
    ];

    public const array REQUIRED = [
        'DraftStockTransactionID',
        'SerialNumber',
        'StockTransactionType',
        'Warehouse',
    ];

    public const array READ_ONLY = [
        'Created',
        'Creator',
        'CreatorFullName',
        'Division',
        'IsDraft',
        'ItemCode',
        'ItemDescription',
        'Modified',
        'Modifier',
        'ModifierFullName',
        'SalesOrderLine',
        'SerialNumberID',
        'StockTransactionID',
        'StorageLocationCode',
        'StorageLocationDescription',
        'WarehouseCode',
        'WarehouseDescription',
    ];

    public const array CREATE_ONLY = [
        'ID',
    ];
}
