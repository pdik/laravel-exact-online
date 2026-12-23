<?php

declare(strict_types=1);

namespace Pdik\ExactOnline\Entities\SalesOrder;

use Carbon\CarbonImmutable;
use Pdik\ExactOnline\Entities\Entity;
use Pdik\ExactOnline\Entities\Inventory\StockBatchNumber;
use Pdik\ExactOnline\Entities\Inventory\StockSerialNumber;

/**
 * /api/v1/{division}/salesorder/PlannedSalesReturnLines (GET, POST, PUT, DELETE)
 *
 * @see https://start.exactonline.nl/docs/HlpRestAPIResourcesDetails.aspx?name=SalesOrderPlannedSalesReturnLines
 *
 * @property string|null $ID Primary key
 * @property list<StockBatchNumber>|null $BatchNumbers The collection of batch numbers that belong to the items included in this planned sales return
 * @property int|null $CreateCredit Option to redeliver to replace the goods or to create a credit note for the returned item: 0-Redelivery, 1-Credit Note
 * @property CarbonImmutable|null $Created Creation date
 * @property string|null $Creator User ID of creator
 * @property string|null $CreatorFullName Name of creator
 * @property int|null $Division Division code
 * @property string|null $GoodDeliveryLineID Goods delivery line of the particular item
 * @property string|null $Item Item ID. This item must link to the provided warehouse for POST.
 * @property string|null $ItemCode Code of item
 * @property string|null $ItemDescription Description of item
 * @property int|null $LineNumber Line number
 * @property CarbonImmutable|null $Modified Last modified date
 * @property string|null $Modifier User ID of modifier
 * @property string|null $ModifierFullName Name of modifier
 * @property string|null $Notes Notes
 * @property float|null $PlannedReturnQuantity Expected quantity to be returned
 * @property string|null $PlannedSalesReturnID Entry number of the planned sales return
 * @property float|null $ReceivedQuantity Actual quantity returned
 * @property string|null $ReturnReasonCodeCode Code of ReasonCode
 * @property string|null $ReturnReasonCodeDescription Description of ReasonCode
 * @property string|null $ReturnReasonCodeID Indicates the reason why the planned sales was returned
 * @property string|null $SalesOrderLineID Sales order line of the particular item
 * @property int|null $SalesOrderNumber Saler order of the particular item
 * @property list<StockSerialNumber>|null $SerialNumbers The collection of serial numbers that belong to the items included in this planned sales return
 * @property string|null $StockTransactionEntryID Entry number of the stock transaction
 * @property string|null $StorageLocation Storage location
 * @property string|null $StorageLocationCode Storage location code
 * @property string|null $StorageLocationDescription Storage location description
 * @property int|null $StorageLocationSequenceNumber Sequence number of planned sales return (Premium Only)
 * @property string|null $UnitCode Code of item's sales unit
 * @property string|null $UnitDescription Description of item's sales unit
 */
class PlannedSalesReturnLine extends Entity
{
    public const string PATH = 'salesorder/PlannedSalesReturnLines';

    public const array METHODS = ['GET', 'POST', 'PUT', 'DELETE'];

    public const ?string SCOPE = 'sales-orders';

    public const array TYPES = [
        'ID' => 'guid',
        'CreateCredit' => 'int',
        'Created' => 'datetime',
        'Creator' => 'guid',
        'CreatorFullName' => 'string',
        'Division' => 'int',
        'GoodDeliveryLineID' => 'guid',
        'Item' => 'guid',
        'ItemCode' => 'string',
        'ItemDescription' => 'string',
        'LineNumber' => 'int',
        'Modified' => 'datetime',
        'Modifier' => 'guid',
        'ModifierFullName' => 'string',
        'Notes' => 'string',
        'PlannedReturnQuantity' => 'float',
        'PlannedSalesReturnID' => 'guid',
        'ReceivedQuantity' => 'float',
        'ReturnReasonCodeCode' => 'string',
        'ReturnReasonCodeDescription' => 'string',
        'ReturnReasonCodeID' => 'guid',
        'SalesOrderLineID' => 'guid',
        'SalesOrderNumber' => 'int',
        'StockTransactionEntryID' => 'guid',
        'StorageLocation' => 'guid',
        'StorageLocationCode' => 'string',
        'StorageLocationDescription' => 'string',
        'StorageLocationSequenceNumber' => 'int',
        'UnitCode' => 'string',
        'UnitDescription' => 'string',
    ];

    public const array RELATIONS = [
        'BatchNumbers' => StockBatchNumber::class,
        'SerialNumbers' => StockSerialNumber::class,
    ];

    public const array REQUIRED = [
        'CreateCredit',
        'GoodDeliveryLineID',
        'Item',
        'PlannedReturnQuantity',
        'ReceivedQuantity',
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
        'PlannedSalesReturnID',
        'ReturnReasonCodeCode',
        'ReturnReasonCodeDescription',
        'ReturnReasonCodeID',
        'SalesOrderLineID',
        'SalesOrderNumber',
        'StockTransactionEntryID',
        'StorageLocationCode',
        'StorageLocationDescription',
        'StorageLocationSequenceNumber',
        'UnitCode',
        'UnitDescription',
    ];

    public const array CREATE_ONLY = [
        'ID',
        'BatchNumbers',
        'SerialNumbers',
    ];
}
