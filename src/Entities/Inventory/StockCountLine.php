<?php

declare(strict_types=1);

namespace Pdik\ExactOnline\Entities\Inventory;

use Carbon\CarbonImmutable;
use Pdik\ExactOnline\Entities\Entity;

/**
 * /api/v1/{division}/inventory/StockCountLines (GET, POST, PUT, DELETE)
 *
 * @see https://start.exactonline.nl/docs/HlpRestAPIResourcesDetails.aspx?name=InventoryStockCountLines
 *
 * @property string|null $ID Primary key
 * @property list<StockBatchNumber>|null $BatchNumbers The collection of batch numbers that belong to the items included in this stock count
 * @property float|null $CostPrice Cost price of the item that is used to create the stock count
 * @property CarbonImmutable|null $Created Creation date
 * @property string|null $Creator User ID of creator
 * @property string|null $CreatorFullName Name of creator
 * @property int|null $Division Division code
 * @property string|null $Item Reference to the item for which the stock is counted
 * @property string|null $ItemCode Item code
 * @property float|null $ItemCostPrice Current standard/actual item cost price
 * @property string|null $ItemDescription Description of item
 * @property bool|null $ItemDivisable Indicates if fractional quantities of the item can be used, for example quantity = 0.4
 * @property int|null $LineNumber Line number
 * @property CarbonImmutable|null $Modified Last modified date
 * @property string|null $Modifier User ID of modifier
 * @property string|null $ModifierFullName Name of modifier
 * @property float|null $QuantityDifference The difference between the current quantity in stock and the new quantity in stock. For example specify -1 for this field to correct the qua...
 * @property float|null $QuantityInStock The current quantity available in stock
 * @property float|null $QuantityNew The new quantity in stock. Use this field to correct the quantity when the items in stock are physically counted.
 * @property string|null $ReasonCode Reason code for logistics
 * @property string|null $ReasonCodeDescription Reason code for logistics description
 * @property string|null $ReasonCodeID Reason code for logistics id
 * @property list<StockSerialNumber>|null $SerialNumbers The collection of serial numbers that belong to the items included in this stock count
 * @property string|null $StockCountID Identifies the stock count. All the lines of a stock count have the same StockCountID
 * @property string|null $StockKeepingUnit Stock item's unit description
 * @property string|null $StorageLocation This property is package specific (Stock count can have multiple lines for the same item only if it is for multiple storage locations).
 * @property string|null $StorageLocationCode Storage location code
 * @property string|null $StorageLocationDescription Storage location description
 * @property int|null $StorageLocationSequenceNumber Sequence number for stock count (Premium Only)
 */
class StockCountLine extends Entity
{
    public const string PATH = 'inventory/StockCountLines';

    public const array METHODS = ['GET', 'POST', 'PUT', 'DELETE'];

    public const ?string SCOPE = 'logistics-inventory';

    public const array TYPES = [
        'ID' => 'guid',
        'CostPrice' => 'float',
        'Created' => 'datetime',
        'Creator' => 'guid',
        'CreatorFullName' => 'string',
        'Division' => 'int',
        'Item' => 'guid',
        'ItemCode' => 'string',
        'ItemCostPrice' => 'float',
        'ItemDescription' => 'string',
        'ItemDivisable' => 'bool',
        'LineNumber' => 'int',
        'Modified' => 'datetime',
        'Modifier' => 'guid',
        'ModifierFullName' => 'string',
        'QuantityDifference' => 'float',
        'QuantityInStock' => 'float',
        'QuantityNew' => 'float',
        'ReasonCode' => 'string',
        'ReasonCodeDescription' => 'string',
        'ReasonCodeID' => 'guid',
        'StockCountID' => 'guid',
        'StockKeepingUnit' => 'string',
        'StorageLocation' => 'guid',
        'StorageLocationCode' => 'string',
        'StorageLocationDescription' => 'string',
        'StorageLocationSequenceNumber' => 'int',
    ];

    public const array RELATIONS = [
        'BatchNumbers' => StockBatchNumber::class,
        'SerialNumbers' => StockSerialNumber::class,
    ];

    public const array REQUIRED = [
        'Item',
        'StockCountID',
    ];

    public const array READ_ONLY = [
        'CostPrice',
        'Created',
        'Creator',
        'CreatorFullName',
        'Division',
        'ItemCode',
        'ItemCostPrice',
        'ItemDescription',
        'ItemDivisable',
        'LineNumber',
        'Modified',
        'Modifier',
        'ModifierFullName',
        'QuantityInStock',
        'ReasonCodeDescription',
        'ReasonCodeID',
        'StockKeepingUnit',
        'StorageLocationCode',
        'StorageLocationDescription',
        'StorageLocationSequenceNumber',
    ];

    public const array CREATE_ONLY = [
        'ID',
        'BatchNumbers',
        'SerialNumbers',
    ];
}
