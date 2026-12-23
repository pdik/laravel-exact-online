<?php

declare(strict_types=1);

namespace Pdik\ExactOnline\Entities\PurchaseOrder;

use Carbon\CarbonImmutable;
use Pdik\ExactOnline\Entities\Entity;
use Pdik\ExactOnline\Entities\Inventory\StockBatchNumber;
use Pdik\ExactOnline\Entities\Inventory\StockSerialNumber;

/**
 * /api/v1/{division}/purchaseorder/GoodsReceiptLines (GET, POST)
 *
 * @see https://start.exactonline.nl/docs/HlpRestAPIResourcesDetails.aspx?name=PurchaseOrderGoodsReceiptLines
 *
 * @property string|null $ID The unique identifier of a stock transaction for a goods receipt line. A goods receipt line can be split into multiple storage locations. In...
 * @property list<StockBatchNumber>|null $BatchNumbers Collection of batch numbers
 * @property CarbonImmutable|null $Created Creation date
 * @property string|null $Creator User ID of the creator
 * @property string|null $CreatorFullName Name of the creator
 * @property string|null $Description Goods receipt line description
 * @property int|null $Division Division code
 * @property string|null $Expense Expense related to the Work Breakdown Structure of the selected project. Only available with a professional service license
 * @property string|null $ExpenseDescription Description of expense. Only available with a professional service license
 * @property string|null $GoodsReceiptID All the lines of a goods receipt have the same GoodsReceiptID
 * @property string|null $Item ID of the received item
 * @property string|null $ItemCode Code of the received item
 * @property string|null $ItemDescription Item description
 * @property string|null $ItemUnitCode Unit code of the purchase
 * @property int|null $LineNumber Line number
 * @property string|null $Location ID of the storage location in the warehouse where the item is received
 * @property string|null $LocationCode Code of the storage location in the warehouse where the item is received
 * @property string|null $LocationDescription Description of the storage location in the warehouse where the item is received
 * @property CarbonImmutable|null $Modified Last modified date
 * @property string|null $Modifier User ID of the last modifier
 * @property string|null $ModifierFullName Name of the last modifier
 * @property string|null $Notes Notes
 * @property string|null $Project Reference to project
 * @property string|null $ProjectCode Project code
 * @property string|null $ProjectDescription Project description
 * @property string|null $PurchaseOrderID Reference to purchase order
 * @property string|null $PurchaseOrderLineID ID of the purchase order line that is received
 * @property int|null $PurchaseOrderNumber Order number of the purchase order that is received
 * @property float|null $QuantityOrdered Quantity ordered
 * @property float|null $QuantityReceived Quantity received
 * @property bool|null $Rebill Indicates whether the purchase order line needs to be rebilled. Only available with a professional service license
 * @property list<StockSerialNumber>|null $SerialNumbers Collection of serial numbers
 * @property string|null $SupplierItemCode Supplier item code
 */
class GoodsReceiptLine extends Entity
{
    public const string PATH = 'purchaseorder/GoodsReceiptLines';

    public const array METHODS = ['GET', 'POST'];

    public const ?string SCOPE = 'logistics-wms';

    public const array TYPES = [
        'ID' => 'guid',
        'Created' => 'datetime',
        'Creator' => 'guid',
        'CreatorFullName' => 'string',
        'Description' => 'string',
        'Division' => 'int',
        'Expense' => 'guid',
        'ExpenseDescription' => 'string',
        'GoodsReceiptID' => 'guid',
        'Item' => 'guid',
        'ItemCode' => 'string',
        'ItemDescription' => 'string',
        'ItemUnitCode' => 'string',
        'LineNumber' => 'int',
        'Location' => 'guid',
        'LocationCode' => 'string',
        'LocationDescription' => 'string',
        'Modified' => 'datetime',
        'Modifier' => 'guid',
        'ModifierFullName' => 'string',
        'Notes' => 'string',
        'Project' => 'guid',
        'ProjectCode' => 'string',
        'ProjectDescription' => 'string',
        'PurchaseOrderID' => 'guid',
        'PurchaseOrderLineID' => 'guid',
        'PurchaseOrderNumber' => 'int',
        'QuantityOrdered' => 'float',
        'QuantityReceived' => 'float',
        'Rebill' => 'bool',
        'SupplierItemCode' => 'string',
    ];

    public const array RELATIONS = [
        'BatchNumbers' => StockBatchNumber::class,
        'SerialNumbers' => StockSerialNumber::class,
    ];

    public const array REQUIRED = [
        'PurchaseOrderLineID',
        'QuantityReceived',
    ];

    public const array READ_ONLY = [
        'Created',
        'Creator',
        'CreatorFullName',
        'Division',
        'Expense',
        'ExpenseDescription',
        'GoodsReceiptID',
        'Item',
        'ItemCode',
        'ItemDescription',
        'ItemUnitCode',
        'LineNumber',
        'Location',
        'LocationCode',
        'LocationDescription',
        'Modified',
        'Modifier',
        'ModifierFullName',
        'Project',
        'ProjectCode',
        'ProjectDescription',
        'PurchaseOrderID',
        'PurchaseOrderNumber',
        'QuantityOrdered',
        'Rebill',
        'SupplierItemCode',
    ];
}
