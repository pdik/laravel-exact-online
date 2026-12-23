<?php

declare(strict_types=1);

namespace Pdik\ExactOnline\Entities\Sync;

use Carbon\CarbonImmutable;
use Pdik\ExactOnline\Entities\Entity;

/**
 * /api/v1/{division}/sync/PurchaseOrder/PurchaseOrders (GET)
 *
 * @see https://start.exactonline.nl/docs/HlpRestAPIResourcesDetails.aspx?name=SyncPurchaseOrderPurchaseOrders
 *
 * @property int|null $Timestamp Timestamp
 * @property float|null $AmountDC Amount in the default currency of the company
 * @property float|null $AmountFC Amount in the currency of the transaction
 * @property int|null $ApprovalStatus Approval status of purchase order. 0=Awaiting approval, 1=Automatically, 2=Approved. Approve a new purchase order by giving value 2 if user...
 * @property string|null $ApprovalStatusDescription Description of ApprovalStatus
 * @property CarbonImmutable|null $Approved Approval datetime
 * @property string|null $Approver User who approved the purchase order
 * @property string|null $ApproverFullName Name of approver
 * @property string|null $CostCenter Reference to Cost center
 * @property string|null $CostCenterCode Code of Cost Center (user-defined ID)
 * @property string|null $CostCenterDescription Description of Cost Center
 * @property string|null $CostUnit Reference to Cost Unit
 * @property string|null $CostUnitCode Code of Cost Unit (user-defined ID)
 * @property string|null $CostUnitDescription Description of Cost Unit
 * @property CarbonImmutable|null $Created Creation date
 * @property string|null $Creator User ID of creator
 * @property string|null $CreatorFullName Name of creator
 * @property string|null $Currency Currency code
 * @property string|null $CustomField Custom field endpoint. Provided only for the Exact Online Premium users.
 * @property string|null $DeliveryAccount Reference to account for delivery
 * @property string|null $DeliveryAccountCode Delivery account code
 * @property string|null $DeliveryAccountName Account name
 * @property string|null $DeliveryAddress Reference to shipping address
 * @property string|null $DeliveryContact Reference to contact for delivery
 * @property string|null $DeliveryContactPersonFullName Name of the contact person of the customer who will receive delivered goods
 * @property string|null $Description Description
 * @property float|null $Discount Discount in percentage for item.
 * @property int|null $Division Division code
 * @property string|null $Document Document that is manually linked to the purchase order
 * @property int|null $DocumentNumber Number of the document
 * @property string|null $DocumentSubject Subject of the document
 * @property bool|null $DropShipment Shows if it is a drop shipment purchase order
 * @property float|null $ExchangeRate The exchange rate between the invoice currency and the default currency of the division.
 * @property string|null $Expense Expense related to the Work Breakdown Structure of the selected project. Only available with a professional service license
 * @property string|null $ExpenseDescription Description of expense. Only available with a professional service license
 * @property string|null $ID Primary key
 * @property string|null $IncotermAddress Address of Incoterm
 * @property string|null $IncotermCode Code of Incoterm
 * @property int|null $IncotermVersion Version of Incoterm Supported version for Incoterms : 2010, 2020
 * @property float|null $InvoicedQuantity Quantity of item that has been invoiced
 * @property int|null $InvoiceStatus Invoice status of purchase order: 10-Open, 20-Partial, 30-Complete, 40-Canceled
 * @property int|null $IsBatchNumberItem Indicates that an Item is an batch item
 * @property int|null $IsSerialNumberItem Indicates that an Item is an serial item
 * @property string|null $Item Reference to the item for purchase order
 * @property string|null $ItemBarcode Barcode of the item (numeric string)
 * @property string|null $ItemCode Item code
 * @property string|null $ItemDescription Description of item
 * @property bool|null $ItemDivisable Indicates if fractional quantities of the item can be used, for example quantity = 0.4
 * @property int|null $LineNumber Line number
 * @property CarbonImmutable|null $Modified Last modified date
 * @property string|null $Modifier User ID of modifier
 * @property string|null $ModifierFullName Name of modifier
 * @property float|null $NetPrice The net price is the unit price (VAT code taken into account) with any discount applied
 * @property string|null $Notes Notes
 * @property CarbonImmutable|null $OrderDate Order date
 * @property int|null $OrderNumber Human readable id of the purchase order
 * @property int|null $OrderStatus Purchase order status: 10-Open, 20-Partial, 30-Complete, 40-Canceled
 * @property string|null $PaymentCondition The payment condition code used for due date and discount calculation
 * @property string|null $PaymentConditionDescription Description of payment condition
 * @property string|null $Project Reference to project. Only available with a professional service license
 * @property string|null $ProjectCode Project code. Only available with a professional service license
 * @property string|null $ProjectDescription Description of the project. Only available with a professional service license
 * @property string|null $PurchaseAgent Purchase agent
 * @property string|null $PurchaseAgentFullName Name of purchase agent
 * @property string|null $PurchaseOrderID The Purchase OrderID identifies the purchase order. All the lines of a purchase order have the same Purchase Order ID
 * @property float|null $Quantity Quantity in item units
 * @property float|null $QuantityInPurchaseUnits Quantity in purchase units. Use this field when creating a purchase order
 * @property bool|null $Rebill Indicates whether the purchase order line needs to be rebilled. Only available with a professional service license
 * @property CarbonImmutable|null $ReceiptDate This field shows the date the goods are expected to be received.
 * @property int|null $ReceiptStatus Receipt status of purchase order: 10-Open, 20-Partial, 30-Complete, 40-Canceled
 * @property float|null $ReceivedQuantity Quantity of goods received
 * @property string|null $Remarks Include any relevant remarks regarding the purchase order.
 * @property string|null $SalesOrder Reference to sales order when purchase order generated via back to back sales order. Show NULL if more than one sales order is linked to the...
 * @property string|null $SalesOrderLine Sales order line of the sales order that Is linked to a back to back sales order in purchase order. Show NULL if more than one sales order i...
 * @property int|null $SalesOrderLineNumber Number of the sales order line. Show NULL if more than one sales order is linked to the purchase order line.
 * @property int|null $SalesOrderNumber Number of the sales order. Show NULL if more than one sales order is linked to the purchase order line.
 * @property string|null $SelectionCode ID of selection code. Only supported by the Plus, Professional and Premium for Wholesale & Distribution and Manufacturing
 * @property string|null $SelectionCodeCode Code of selection code
 * @property string|null $SelectionCodeDescription Description of selection code
 * @property int|null $SendingMethod SendingMethod
 * @property string|null $ShippingMethod Shipping Method
 * @property string|null $ShippingMethodCode Code of Shipping Method
 * @property string|null $ShippingMethodDescription Description of Shipping Method
 * @property int|null $Source This shows how the purchase order was created: 1-Manual entry, 2-Import, 3-Other, 4-Purchase order, 5-Sales order, 6-Supplier's items, 7-Sub...
 * @property string|null $Supplier Reference to supplier account
 * @property string|null $SupplierCode Code of supplier
 * @property string|null $SupplierContact Contact of supplier
 * @property string|null $SupplierContactPersonFullName Contact person full name of supplier
 * @property string|null $SupplierItemCode Code the supplier uses for this item
 * @property int|null $SupplierItemCopyRemarks Indicate if the notes content should be copied from SupplierItem's remarks. The default follows the CopyRemarks value from SupplierItem. Val...
 * @property string|null $SupplierName Name of supplier
 * @property string|null $Unit Code of item unit
 * @property string|null $UnitDescription Description of unit
 * @property float|null $UnitPrice Item price per purchase unit
 * @property float|null $VATAmount Total VAT amount in the currency of the transaction
 * @property string|null $VATCode The VAT code used when the invoice was registered
 * @property string|null $VATDescription Description of vat code
 * @property float|null $VATPercentage The VAT percentage of the VAT code. This is the percentage at the moment the invoice is created. It's also used by the default calculation o...
 * @property string|null $Warehouse Warehouse
 * @property string|null $WarehouseCode Code of Warehouse
 * @property string|null $WarehouseDescription Description of Warehouse
 * @property string|null $YourRef The reference number of the customer
 */
class PurchaseOrder extends Entity
{
    public const string PATH = 'sync/PurchaseOrder/PurchaseOrders';

    public const array METHODS = ['GET'];

    public const array KEY = ['Timestamp'];

    public const ?string SCOPE = 'purchase-orders';

    public const array TYPES = [
        'Timestamp' => 'int64',
        'AmountDC' => 'float',
        'AmountFC' => 'float',
        'ApprovalStatus' => 'int',
        'ApprovalStatusDescription' => 'string',
        'Approved' => 'datetime',
        'Approver' => 'guid',
        'ApproverFullName' => 'string',
        'CostCenter' => 'guid',
        'CostCenterCode' => 'string',
        'CostCenterDescription' => 'string',
        'CostUnit' => 'guid',
        'CostUnitCode' => 'string',
        'CostUnitDescription' => 'string',
        'Created' => 'datetime',
        'Creator' => 'guid',
        'CreatorFullName' => 'string',
        'Currency' => 'string',
        'CustomField' => 'string',
        'DeliveryAccount' => 'guid',
        'DeliveryAccountCode' => 'string',
        'DeliveryAccountName' => 'string',
        'DeliveryAddress' => 'guid',
        'DeliveryContact' => 'guid',
        'DeliveryContactPersonFullName' => 'string',
        'Description' => 'string',
        'Discount' => 'float',
        'Division' => 'int',
        'Document' => 'guid',
        'DocumentNumber' => 'int',
        'DocumentSubject' => 'string',
        'DropShipment' => 'bool',
        'ExchangeRate' => 'float',
        'Expense' => 'guid',
        'ExpenseDescription' => 'string',
        'ID' => 'guid',
        'IncotermAddress' => 'string',
        'IncotermCode' => 'string',
        'IncotermVersion' => 'int',
        'InvoicedQuantity' => 'float',
        'InvoiceStatus' => 'int',
        'IsBatchNumberItem' => 'int',
        'IsSerialNumberItem' => 'int',
        'Item' => 'guid',
        'ItemBarcode' => 'string',
        'ItemCode' => 'string',
        'ItemDescription' => 'string',
        'ItemDivisable' => 'bool',
        'LineNumber' => 'int',
        'Modified' => 'datetime',
        'Modifier' => 'guid',
        'ModifierFullName' => 'string',
        'NetPrice' => 'float',
        'Notes' => 'string',
        'OrderDate' => 'datetime',
        'OrderNumber' => 'int',
        'OrderStatus' => 'int',
        'PaymentCondition' => 'string',
        'PaymentConditionDescription' => 'string',
        'Project' => 'guid',
        'ProjectCode' => 'string',
        'ProjectDescription' => 'string',
        'PurchaseAgent' => 'guid',
        'PurchaseAgentFullName' => 'string',
        'PurchaseOrderID' => 'guid',
        'Quantity' => 'float',
        'QuantityInPurchaseUnits' => 'float',
        'Rebill' => 'bool',
        'ReceiptDate' => 'datetime',
        'ReceiptStatus' => 'int',
        'ReceivedQuantity' => 'float',
        'Remarks' => 'string',
        'SalesOrder' => 'guid',
        'SalesOrderLine' => 'guid',
        'SalesOrderLineNumber' => 'int',
        'SalesOrderNumber' => 'int',
        'SelectionCode' => 'guid',
        'SelectionCodeCode' => 'string',
        'SelectionCodeDescription' => 'string',
        'SendingMethod' => 'int',
        'ShippingMethod' => 'guid',
        'ShippingMethodCode' => 'string',
        'ShippingMethodDescription' => 'string',
        'Source' => 'int',
        'Supplier' => 'guid',
        'SupplierCode' => 'string',
        'SupplierContact' => 'guid',
        'SupplierContactPersonFullName' => 'string',
        'SupplierItemCode' => 'string',
        'SupplierItemCopyRemarks' => 'int',
        'SupplierName' => 'string',
        'Unit' => 'string',
        'UnitDescription' => 'string',
        'UnitPrice' => 'float',
        'VATAmount' => 'float',
        'VATCode' => 'string',
        'VATDescription' => 'string',
        'VATPercentage' => 'float',
        'Warehouse' => 'guid',
        'WarehouseCode' => 'string',
        'WarehouseDescription' => 'string',
        'YourRef' => 'string',
    ];
}
