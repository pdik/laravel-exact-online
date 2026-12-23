<?php

declare(strict_types=1);

namespace Pdik\ExactOnline\Entities\SalesOrder;

use Carbon\CarbonImmutable;
use Pdik\ExactOnline\Entities\Entity;
use Pdik\ExactOnline\Entities\Inventory\StockBatchNumber;
use Pdik\ExactOnline\Entities\Inventory\StockSerialNumber;

/**
 * /api/v1/{division}/salesorder/DropShipmentLines (GET, POST, PUT)
 *
 * @see https://start.exactonline.nl/docs/HlpRestAPIResourcesDetails.aspx?name=SalesOrderDropShipmentLines
 *
 * @property string|null $ID The unique identifier of a stock transaction for a dropshipment line.
 * @property list<StockBatchNumber>|null $BatchNumbers Collection of batch numbers
 * @property CarbonImmutable|null $Created Creation date
 * @property string|null $Creator User ID of creator
 * @property string|null $CreatorFullName Name of creator
 * @property string|null $CustomerItemCode Code the customer uses for this item
 * @property CarbonImmutable|null $DeliveryDate Date of goods delivery
 * @property string|null $Description Description of sales order dropshipment
 * @property int|null $Division Division code
 * @property string|null $EntryID The EntryID identifies the dropshipment. All the lines of a dropshipment have the same EntryID
 * @property string|null $Item Reference to item
 * @property string|null $ItemCode Item code
 * @property string|null $ItemDescription Description of item
 * @property int|null $LineNumber Line number
 * @property CarbonImmutable|null $Modified Last modified date
 * @property string|null $Modifier User ID of modifier
 * @property string|null $ModifierFullName Name of modifier
 * @property string|null $Notes Notes
 * @property string|null $PurchaseOrderLineID Reference to purchase order
 * @property float|null $QuantityDelivered Quantity delivered
 * @property float|null $QuantityOrdered Quantity ordered
 * @property string|null $SalesOrderLineID Reference to sales order
 * @property int|null $SalesOrderLineNumber Sales order line number
 * @property int|null $SalesOrderNumber Sales order number
 * @property list<StockSerialNumber>|null $SerialNumbers Collection of serial numbers
 * @property string|null $TrackingNumber Reference to tracking number
 * @property string|null $Unitcode Code of item unit
 */
class DropShipmentLine extends Entity
{
    public const string PATH = 'salesorder/DropShipmentLines';

    public const array METHODS = ['GET', 'POST', 'PUT'];

    public const ?string SCOPE = 'logistics-wms';

    public const array TYPES = [
        'ID' => 'guid',
        'Created' => 'datetime',
        'Creator' => 'guid',
        'CreatorFullName' => 'string',
        'CustomerItemCode' => 'string',
        'DeliveryDate' => 'datetime',
        'Description' => 'string',
        'Division' => 'int',
        'EntryID' => 'guid',
        'Item' => 'guid',
        'ItemCode' => 'string',
        'ItemDescription' => 'string',
        'LineNumber' => 'int',
        'Modified' => 'datetime',
        'Modifier' => 'guid',
        'ModifierFullName' => 'string',
        'Notes' => 'string',
        'PurchaseOrderLineID' => 'guid',
        'QuantityDelivered' => 'float',
        'QuantityOrdered' => 'float',
        'SalesOrderLineID' => 'guid',
        'SalesOrderLineNumber' => 'int',
        'SalesOrderNumber' => 'int',
        'TrackingNumber' => 'string',
        'Unitcode' => 'string',
    ];

    public const array RELATIONS = [
        'BatchNumbers' => StockBatchNumber::class,
        'SerialNumbers' => StockSerialNumber::class,
    ];

    public const array REQUIRED = [
        'PurchaseOrderLineID',
        'QuantityDelivered',
        'SalesOrderLineID',
    ];

    public const array READ_ONLY = [
        'Created',
        'Creator',
        'CreatorFullName',
        'CustomerItemCode',
        'DeliveryDate',
        'Division',
        'Item',
        'ItemCode',
        'ItemDescription',
        'LineNumber',
        'Modified',
        'Modifier',
        'ModifierFullName',
        'QuantityOrdered',
        'SalesOrderLineNumber',
        'SalesOrderNumber',
        'Unitcode',
    ];

    public const array CREATE_ONLY = [
        'ID',
        'BatchNumbers',
        'SerialNumbers',
    ];
}
