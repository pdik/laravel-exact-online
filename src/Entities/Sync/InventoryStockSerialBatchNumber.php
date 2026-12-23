<?php

declare(strict_types=1);

namespace Pdik\ExactOnline\Entities\Sync;

use Carbon\CarbonImmutable;
use Pdik\ExactOnline\Entities\Entity;

/**
 * /api/v1/{division}/sync/Inventory/StockSerialBatchNumbers (GET)
 *
 * @see https://start.exactonline.nl/docs/HlpRestAPIResourcesDetails.aspx?name=SyncInventoryStockSerialBatchNumbers
 *
 * @property int|null $Timestamp Timestamp
 * @property CarbonImmutable|null $Created Creation date
 * @property string|null $Creator User ID of creator
 * @property string|null $CreatorFullName Name of creator
 * @property int|null $Division Division code
 * @property string|null $DraftStockTransactionLocation ID of draft stock transaction storage location associated with this serial or batch number.
 * @property string|null $DraftTransactionID ID representing a group of serial or batch numbers being reserved for use in a subsequent stock transaction
 * @property string|null $ID Primary Key
 * @property int|null $IsDraft Boolean value indicating if this serial or batch number is being reserved
 * @property string|null $Item Item
 * @property string|null $ItemCode Item code
 * @property string|null $ItemDescription Description of item
 * @property CarbonImmutable|null $Modified Last modified date
 * @property string|null $Modifier User ID of modifier
 * @property string|null $ModifierFullName Name of modifier
 * @property string|null $ParentID ID of the main item. Only applicable for assembled item
 * @property string|null $PicklistLine ID of picking list associated with this serial or batch number.
 * @property string|null $PickOrderLine ID of pick order associated with this serial or batch number.
 * @property string|null $PurchaseTransaction ID of purchase transaction associated with this serial or batch number.
 * @property float|null $Quantity Quantity of this serial or batch number entering or leaving inventory
 * @property string|null $Remarks Remarks
 * @property string|null $SalesOrderLine ID of sales order in which this serial or batch number was reserved. Provided only for the Exact Online Premium users.
 * @property string|null $SalesReturnLine ID of sales return associated with this serial or batch number.
 * @property string|null $SalesTransaction ID of sales transaction associated with this serial or batch number.
 * @property string|null $SerialBatchNumber Serial or Batch Number ID
 * @property string|null $StockCountLine ID of stock count entry
 * @property string|null $StockTransactionID ID of the stock transaction in which this serial or batch number was used
 * @property string|null $StockTransactionLocation ID of stock transaction location associated with this serial or batch number.
 * @property int|null $StockTransactionType Type of stock transaction associated with this serial or batch number. Available values: 10 = Opening balance 120 = Goods delivery 121 = Sal...
 * @property string|null $StorageLocation Storage location which this serial or batch number is entering or leaving
 * @property string|null $StorageLocationCode Code of the storage location which this serial or batch number is entering or leaving
 * @property string|null $StorageLocationDescription Description of the storage location which this serial or batch number is entering or leaving
 * @property string|null $Warehouse Warehouse which this serial or batch number is entering or leaving
 * @property string|null $WarehouseCode Code of the warehouse which this serial or batch number is entering or leaving
 * @property string|null $WarehouseDescription Description of the warehouse which this serial or batch number is entering or leaving
 * @property string|null $WarehouseTransferLine ID of warehouse transfer associated with this serial or batch number.
 */
class InventoryStockSerialBatchNumber extends Entity
{
    public const string PATH = 'sync/Inventory/StockSerialBatchNumbers';

    public const array METHODS = ['GET'];

    public const array KEY = ['Timestamp'];

    public const ?string SCOPE = 'logistics-inventory sales-orders purchase-orders';

    public const array TYPES = [
        'Timestamp' => 'int64',
        'Created' => 'datetime',
        'Creator' => 'guid',
        'CreatorFullName' => 'string',
        'Division' => 'int',
        'DraftStockTransactionLocation' => 'guid',
        'DraftTransactionID' => 'guid',
        'ID' => 'guid',
        'IsDraft' => 'int',
        'Item' => 'guid',
        'ItemCode' => 'string',
        'ItemDescription' => 'string',
        'Modified' => 'datetime',
        'Modifier' => 'guid',
        'ModifierFullName' => 'string',
        'ParentID' => 'guid',
        'PicklistLine' => 'guid',
        'PickOrderLine' => 'guid',
        'PurchaseTransaction' => 'guid',
        'Quantity' => 'float',
        'Remarks' => 'string',
        'SalesOrderLine' => 'guid',
        'SalesReturnLine' => 'guid',
        'SalesTransaction' => 'guid',
        'SerialBatchNumber' => 'guid',
        'StockCountLine' => 'guid',
        'StockTransactionID' => 'guid',
        'StockTransactionLocation' => 'guid',
        'StockTransactionType' => 'int',
        'StorageLocation' => 'guid',
        'StorageLocationCode' => 'string',
        'StorageLocationDescription' => 'string',
        'Warehouse' => 'guid',
        'WarehouseCode' => 'string',
        'WarehouseDescription' => 'string',
        'WarehouseTransferLine' => 'guid',
    ];
}
