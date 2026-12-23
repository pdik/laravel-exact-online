<?php

declare(strict_types=1);

namespace Pdik\ExactOnline\Entities\PurchaseOrder;

use Carbon\CarbonImmutable;
use Pdik\ExactOnline\Entities\Entity;
use Pdik\ExactOnline\Entities\Inventory\StockBatchNumber;
use Pdik\ExactOnline\Entities\Inventory\StockSerialNumber;

/**
 * /api/v1/{division}/purchaseorder/PurchaseReturnLines (GET, POST, PUT)
 *
 * @see https://start.exactonline.nl/docs/HlpRestAPIResourcesDetails.aspx?name=PurchaseOrderPurchaseReturnLines
 *
 * @property string|null $ID Primary key
 * @property list<StockBatchNumber>|null $BatchNumbers Collection of batch numbers
 * @property bool|null $CreateCredit Credit note
 * @property CarbonImmutable|null $Created Creation date
 * @property string|null $Creator User ID of the creator
 * @property string|null $CreatorFullName Name of the creator
 * @property int|null $Division Division code
 * @property string|null $EntryID EntryID identifies the purchase return. All the lines of purchase return have the same Entry ID
 * @property string|null $Expense Expense related to the Work Breakdown Structure of the selected project. Only available with a professional service license
 * @property string|null $ExpenseDescription Description of expense. Only available with a professional service license
 * @property string|null $GoodsReceiptLineID ID of the goods receipts line
 * @property string|null $Item The unique identifier of the item being returned
 * @property string|null $ItemCode Code of the returned item
 * @property string|null $ItemDescription Item Description
 * @property int|null $LineNumber LineNumber
 * @property string|null $Location ID of the storage location in the warehouse where the item is returned
 * @property string|null $LocationCode Code of the storage location in the warehouse where the item is returned
 * @property string|null $LocationDescription Description of the storage location in the warehouse where the item is returned
 * @property CarbonImmutable|null $Modified Last modified date
 * @property string|null $Modifier User ID of the last modifier
 * @property string|null $ModifierFullName Name of the last modifier
 * @property string|null $Notes Notes related to the return
 * @property string|null $Project Reference to project. Only available with a professional service license
 * @property string|null $ProjectCode Project code. Only available with a professional service license
 * @property string|null $ProjectDescription Description of the project. Only available with a professional service license
 * @property string|null $PurchaseOrderLineID ID of the purchase order line that is returned
 * @property int|null $PurchaseOrderNumber Order number of the purchase order that is returned
 * @property bool|null $Rebill Indicates whether the purchase order line needs to be rebilled. Only available with a professional service license
 * @property int|null $ReceiptNumber Receipt number of the return
 * @property float|null $ReceivedQuantity Quantity received
 * @property float|null $ReturnQuantity Quantity returned
 * @property string|null $ReturnReasonCodeDescription Description of ReasonCode
 * @property string|null $ReturnReasonCodeID Indicates the reason why the purchase was returned
 * @property list<StockSerialNumber>|null $SerialNumbers Collection of serial numbers
 * @property string|null $SupplierItemCode Supplier item code
 * @property string|null $UnitCode Unit code of the purchase
 */
class PurchaseReturnLine extends Entity
{
    public const string PATH = 'purchaseorder/PurchaseReturnLines';

    public const array METHODS = ['GET', 'POST', 'PUT'];

    public const ?string SCOPE = 'logistics-wms';

    public const array TYPES = [
        'ID' => 'guid',
        'CreateCredit' => 'bool',
        'Created' => 'datetime',
        'Creator' => 'guid',
        'CreatorFullName' => 'string',
        'Division' => 'int',
        'EntryID' => 'guid',
        'Expense' => 'guid',
        'ExpenseDescription' => 'string',
        'GoodsReceiptLineID' => 'guid',
        'Item' => 'guid',
        'ItemCode' => 'string',
        'ItemDescription' => 'string',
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
        'PurchaseOrderLineID' => 'guid',
        'PurchaseOrderNumber' => 'int',
        'Rebill' => 'bool',
        'ReceiptNumber' => 'int',
        'ReceivedQuantity' => 'float',
        'ReturnQuantity' => 'float',
        'ReturnReasonCodeDescription' => 'string',
        'ReturnReasonCodeID' => 'guid',
        'SupplierItemCode' => 'string',
        'UnitCode' => 'string',
    ];

    public const array RELATIONS = [
        'BatchNumbers' => StockBatchNumber::class,
        'SerialNumbers' => StockSerialNumber::class,
    ];

    public const array REQUIRED = [
        'GoodsReceiptLineID',
        'PurchaseOrderLineID',
        'ReturnQuantity',
    ];

    public const array READ_ONLY = [
        'Created',
        'Creator',
        'CreatorFullName',
        'Division',
        'Expense',
        'ExpenseDescription',
        'Item',
        'ItemCode',
        'ItemDescription',
        'LineNumber',
        'LocationCode',
        'LocationDescription',
        'Modified',
        'Modifier',
        'ModifierFullName',
        'Project',
        'ProjectCode',
        'ProjectDescription',
        'PurchaseOrderNumber',
        'Rebill',
        'ReceiptNumber',
        'ReceivedQuantity',
        'ReturnReasonCodeDescription',
        'ReturnReasonCodeID',
        'SupplierItemCode',
        'UnitCode',
    ];

    public const array CREATE_ONLY = [
        'ID',
        'BatchNumbers',
        'SerialNumbers',
    ];
}
