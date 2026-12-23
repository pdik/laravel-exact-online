<?php

declare(strict_types=1);

namespace Pdik\ExactOnline\Entities\PurchaseOrder;

use Carbon\CarbonImmutable;
use Pdik\ExactOnline\Entities\Entity;

/**
 * /api/v1/{division}/purchaseorder/PurchaseOrders (GET, POST, PUT, DELETE)
 *
 * @see https://start.exactonline.nl/docs/HlpRestAPIResourcesDetails.aspx?name=PurchaseOrderPurchaseOrders
 *
 * @property string|null $PurchaseOrderID Primary key
 * @property float|null $AmountDC Total amount in the default currency of the company
 * @property float|null $AmountFC Total amount in the currency of the transaction
 * @property int|null $ApprovalStatus Approval status of purchase order. 0=Awaiting approval, 1=Automatically, 2=Approved.
 * @property string|null $ApprovalStatusDescription Description of ApprovalStatus
 * @property CarbonImmutable|null $Approved Approval datetime
 * @property string|null $Approver User who approved the purchase order
 * @property string|null $ApproverFullName Name of approver
 * @property CarbonImmutable|null $Created Creation date
 * @property string|null $Creator User ID of creator
 * @property string|null $CreatorFullName Name of creator
 * @property string|null $Currency Currency code
 * @property string|null $DeliveryAccount Reference to account for delivery
 * @property string|null $DeliveryAccountCode Delivery account code
 * @property string|null $DeliveryAccountName Account name
 * @property string|null $DeliveryAddress Reference to shipping address
 * @property string|null $DeliveryContact Reference to contact for delivery
 * @property string|null $DeliveryContactPersonFullName Name of the contact person of the customer who will receive delivered goods
 * @property string|null $Description Description of the purchase order
 * @property int|null $Division Division code
 * @property string|null $Document Document that is manually linked to the purchase order
 * @property string|null $DocumentSubject Subject of the document
 * @property bool|null $DropShipment Shows if it is a drop shipment purchase order
 * @property float|null $ExchangeRate The exchange rate between the invoice currency and the default currency of the division.
 * @property string|null $IncotermAddress Address of Incoterm
 * @property string|null $IncotermCode Code of Incoterm
 * @property int|null $IncotermVersion Version of Incoterm Supported version for Incoterms : 2010, 2020
 * @property int|null $InvoiceStatus Invoice status of purchase order: 10-Open, 20-Partial, 30-Complete, 40-Canceled
 * @property CarbonImmutable|null $Modified Last modified date
 * @property string|null $Modifier User ID of modifier
 * @property string|null $ModifierFullName Name of modifier
 * @property CarbonImmutable|null $OrderDate Order date
 * @property int|null $OrderNumber Human readable id of the purchase order
 * @property int|null $OrderStatus Purchase order status: 10-Open, 20-Partial, 30-Complete, 40-Canceled
 * @property string|null $PaymentCondition The payment condition code used for due date and discount calculation
 * @property string|null $PaymentConditionDescription Description of payment condition
 * @property string|null $PurchaseAgent Purchase agent
 * @property string|null $PurchaseAgentFullName Name of purchase agent
 * @property int|null $PurchaseOrderLineCount Total row count of lines
 * @property list<PurchaseOrderLine>|null $PurchaseOrderLines Collection of lines
 * @property CarbonImmutable|null $ReceiptDate This field shows the date the goods are expected to be received.
 * @property int|null $ReceiptStatus Receipt status of purchase order: 10-Open, 20-Partial, 30-Complete, 40-Canceled
 * @property string|null $Remarks Include any relevant remarks regarding the purchase order.
 * @property string|null $SalesOrder Reference to sales order when purchase order generated via back to back sales order. Show NULL if more than one sales order is linked to the...
 * @property int|null $SalesOrderNumber Number of the sales order. Show NULL if more than one sales order is linked to the purchase order.
 * @property string|null $SelectionCode ID of selection code. Only supported by the Plus, Professional and Premium for Wholesale & Distribution and Manufacturing
 * @property string|null $SelectionCodeCode Code of selection code
 * @property string|null $SelectionCodeDescription Description of selection code
 * @property string|null $ShippingMethod ShippingMethod
 * @property string|null $ShippingMethodCode Code of ShippingMethod
 * @property string|null $ShippingMethodDescription Description of ShippingMethod
 * @property int|null $Source This shows how the purchase order was created: 1-Manual entry, 2-Import, 3-Other, 4-Purchase order, 5-Sales order, 6-Supplier's items, 7-Sub...
 * @property string|null $Supplier Reference to supplier account
 * @property string|null $SupplierCode Code of supplier
 * @property string|null $SupplierContact Contact of supplier
 * @property string|null $SupplierContactPersonFullName Contact person full name of supplier
 * @property string|null $SupplierName Name of supplier
 * @property float|null $VATAmount Total VAT amount in the currency of the transaction
 * @property string|null $Warehouse Warehouse
 * @property string|null $WarehouseCode Code of Warehouse
 * @property string|null $WarehouseDescription Description of Warehouse
 * @property string|null $YourRef Shows the reference number associated with the purchase order. Enter a description and reference to make the purchase order easier to identi...
 */
class PurchaseOrder extends Entity
{
    public const string PATH = 'purchaseorder/PurchaseOrders';

    public const array METHODS = ['GET', 'POST', 'PUT', 'DELETE'];

    public const array KEY = ['PurchaseOrderID'];

    public const ?string SCOPE = 'purchase-orders';

    public const bool WEBHOOK = true;

    public const array TYPES = [
        'PurchaseOrderID' => 'guid',
        'AmountDC' => 'float',
        'AmountFC' => 'float',
        'ApprovalStatus' => 'int',
        'ApprovalStatusDescription' => 'string',
        'Approved' => 'datetime',
        'Approver' => 'guid',
        'ApproverFullName' => 'string',
        'Created' => 'datetime',
        'Creator' => 'guid',
        'CreatorFullName' => 'string',
        'Currency' => 'string',
        'DeliveryAccount' => 'guid',
        'DeliveryAccountCode' => 'string',
        'DeliveryAccountName' => 'string',
        'DeliveryAddress' => 'guid',
        'DeliveryContact' => 'guid',
        'DeliveryContactPersonFullName' => 'string',
        'Description' => 'string',
        'Division' => 'int',
        'Document' => 'guid',
        'DocumentSubject' => 'string',
        'DropShipment' => 'bool',
        'ExchangeRate' => 'float',
        'IncotermAddress' => 'string',
        'IncotermCode' => 'string',
        'IncotermVersion' => 'int',
        'InvoiceStatus' => 'int',
        'Modified' => 'datetime',
        'Modifier' => 'guid',
        'ModifierFullName' => 'string',
        'OrderDate' => 'datetime',
        'OrderNumber' => 'int',
        'OrderStatus' => 'int',
        'PaymentCondition' => 'string',
        'PaymentConditionDescription' => 'string',
        'PurchaseAgent' => 'guid',
        'PurchaseAgentFullName' => 'string',
        'PurchaseOrderLineCount' => 'int',
        'ReceiptDate' => 'datetime',
        'ReceiptStatus' => 'int',
        'Remarks' => 'string',
        'SalesOrder' => 'guid',
        'SalesOrderNumber' => 'int',
        'SelectionCode' => 'guid',
        'SelectionCodeCode' => 'string',
        'SelectionCodeDescription' => 'string',
        'ShippingMethod' => 'guid',
        'ShippingMethodCode' => 'string',
        'ShippingMethodDescription' => 'string',
        'Source' => 'int',
        'Supplier' => 'guid',
        'SupplierCode' => 'string',
        'SupplierContact' => 'guid',
        'SupplierContactPersonFullName' => 'string',
        'SupplierName' => 'string',
        'VATAmount' => 'float',
        'Warehouse' => 'guid',
        'WarehouseCode' => 'string',
        'WarehouseDescription' => 'string',
        'YourRef' => 'string',
    ];

    public const array RELATIONS = [
        'PurchaseOrderLines' => PurchaseOrderLine::class,
    ];

    public const array REQUIRED = [
        'PurchaseOrderLines',
        'Supplier',
    ];

    public const array READ_ONLY = [
        'AmountDC',
        'AmountFC',
        'ApprovalStatus',
        'ApprovalStatusDescription',
        'Approved',
        'Approver',
        'ApproverFullName',
        'Created',
        'Creator',
        'CreatorFullName',
        'DeliveryAccount',
        'DeliveryAccountCode',
        'DeliveryAccountName',
        'DeliveryAddress',
        'DeliveryContact',
        'DeliveryContactPersonFullName',
        'Division',
        'DocumentSubject',
        'DropShipment',
        'InvoiceStatus',
        'Modified',
        'Modifier',
        'ModifierFullName',
        'OrderStatus',
        'PaymentConditionDescription',
        'PurchaseAgentFullName',
        'PurchaseOrderLineCount',
        'ReceiptStatus',
        'SalesOrder',
        'SalesOrderNumber',
        'SelectionCodeCode',
        'SelectionCodeDescription',
        'ShippingMethodCode',
        'ShippingMethodDescription',
        'Source',
        'SupplierCode',
        'SupplierName',
        'VATAmount',
        'WarehouseCode',
        'WarehouseDescription',
    ];

    public const array CREATE_ONLY = [
        'PurchaseOrderID',
        'PurchaseOrderLines',
    ];
}
