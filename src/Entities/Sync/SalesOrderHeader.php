<?php

declare(strict_types=1);

namespace Pdik\ExactOnline\Entities\Sync;

use Carbon\CarbonImmutable;
use Pdik\ExactOnline\Entities\Entity;

/**
 * /api/v1/{division}/sync/SalesOrder/SalesOrderHeaders (GET)
 *
 * @see https://start.exactonline.nl/docs/HlpRestAPIResourcesDetails.aspx?name=SyncSalesOrderSalesOrderHeaders
 *
 * @property int|null $Timestamp Timestamp
 * @property float|null $AmountDC Amount in the default currency of the company
 * @property float|null $AmountDiscount Discount amount in the default currency of the company. Only supported for header
 * @property float|null $AmountDiscountExclVat Discount amount excluding VAT in the default currency of the company. Only supported for header
 * @property float|null $AmountFC Amount in the currency of the transaction
 * @property float|null $AmountFCExclVat Amount exclude VAT in the currency of the transaction. Only supported for header
 * @property int|null $ApprovalStatus Shows if this sales order is approved
 * @property string|null $ApprovalStatusDescription Description of ApprovalStatus
 * @property CarbonImmutable|null $Approved Approval datetime
 * @property string|null $Approver User who approved the sales order
 * @property string|null $ApproverFullName Name of approver
 * @property CarbonImmutable|null $Created Creation date
 * @property string|null $Creator User ID of creator
 * @property string|null $CreatorFullName Name of creator
 * @property string|null $Currency Currency code
 * @property string|null $CustomField Custom field endpoint. Provided only for the Exact Online Premium users.
 * @property string|null $DeliverTo Reference to the delivery customer. For an existing sales order this value can not be changed.
 * @property string|null $DeliverToContactPerson Reference to contact person of delivery customer
 * @property string|null $DeliverToContactPersonFullName Name of contact person of delivery customer
 * @property string|null $DeliverToName Name of delivery customer
 * @property string|null $DeliveryAddress Delivery address
 * @property CarbonImmutable|null $DeliveryDate Delivery date of this line
 * @property int|null $DeliveryStatus Shipping status of the sales order. 12=Open, 20=Partial, 21=Complete, 45=Cancelled
 * @property string|null $DeliveryStatusDescription Description of DeliveryStatus
 * @property string|null $Description Description
 * @property float|null $Discount Discount given on the default price. Discount = (DefaultPrice of Item - PriceItem in line) / DefaultPrice of Item
 * @property int|null $Division Division code
 * @property string|null $Document Document that is manually linked to the sales order
 * @property int|null $DocumentNumber Number of the document
 * @property string|null $DocumentSubject Subject of the document
 * @property string|null $ID Primary key
 * @property string|null $IncotermAddress Address of Incoterm
 * @property string|null $IncotermCode Code of Incoterm
 * @property int|null $IncotermVersion Version of Incoterm Supported version for Incoterms : 2010, 2020
 * @property int|null $InvoiceStatus Invoice status of the sales order. 12=Open, 20=Partial, 21=Complete, 45=Cancelled
 * @property string|null $InvoiceStatusDescription Description of InvoiceStatus
 * @property string|null $InvoiceTo Reference to the customer who will receive the invoice. For an existing sales order this value can not be changed.
 * @property string|null $InvoiceToContactPerson Reference to the contact person of the customer who will receive the invoice
 * @property string|null $InvoiceToContactPersonFullName Name of the contact person of the customer who will receive the invoice
 * @property string|null $InvoiceToName Name of the customer who will receive the invoice
 * @property CarbonImmutable|null $Modified Last modified date
 * @property string|null $Modifier User ID of modifier
 * @property string|null $ModifierFullName Name of modifier
 * @property string|null $Notes Extra notes
 * @property CarbonImmutable|null $OrderDate Order date
 * @property string|null $OrderedBy Customer who ordered the sales order. For an existing sales order this value can not be changed.
 * @property string|null $OrderedByContactPerson Contact person of the customer who ordered the sales order
 * @property string|null $OrderedByContactPersonFullName Name of contact person of the customer who ordered the sales order
 * @property string|null $OrderedByName Name of the customer who ordered the sales order
 * @property string|null $OrderID The OrderID identifies the sales order. All the lines of a sales order have the same OrderID
 * @property int|null $OrderNumber Number of sales order
 * @property string|null $PaymentCondition The payment condition used for due date and discount calculation
 * @property string|null $PaymentConditionDescription Description of PaymentCondition
 * @property string|null $PaymentReference Payment reference for sales order
 * @property string|null $Project The project to which the sales order line is linked. The project can be different per line. Sometimes also the project in the header is fill...
 * @property string|null $ProjectCode Code of Project
 * @property string|null $ProjectDescription Description of Project
 * @property string|null $Remarks Extra remarks
 * @property string|null $SalesChannel ID of Sales channel.
 * @property string|null $SalesChannelCode Code of Sales channel
 * @property string|null $SalesChannelDescription Description of Sales channel
 * @property string|null $Salesperson Sales representative
 * @property string|null $SalespersonFullName Name of sales representative
 * @property string|null $SelectionCode ID of selection code
 * @property string|null $SelectionCodeCode Code of selection code
 * @property string|null $SelectionCodeDescription Description of selection code
 * @property string|null $ShippingMethod ShippingMethod
 * @property string|null $ShippingMethodCode Code of Shipping Method
 * @property string|null $ShippingMethodDescription Description of Shipping Method
 * @property int|null $Status The status of the sales order. 12 = Open, 20 = Partial, 21 = Complete, 45 = Cancelled.
 * @property string|null $StatusDescription Description of Status
 * @property float|null $VATAmount VAT amount in the currency of the transaction
 * @property string|null $VATCode VAT code
 * @property string|null $VATCodeDescription Description of VATCode
 * @property string|null $WarehouseCode Code of Warehouse
 * @property string|null $WarehouseDescription Description of Warehouse
 * @property string|null $WarehouseID Warehouse
 * @property string|null $YourRef The reference number of the customer
 */
class SalesOrderHeader extends Entity
{
    public const string PATH = 'sync/SalesOrder/SalesOrderHeaders';

    public const array METHODS = ['GET'];

    public const array KEY = ['Timestamp'];

    public const ?string SCOPE = 'sales-orders';

    public const array TYPES = [
        'Timestamp' => 'int64',
        'AmountDC' => 'float',
        'AmountDiscount' => 'float',
        'AmountDiscountExclVat' => 'float',
        'AmountFC' => 'float',
        'AmountFCExclVat' => 'float',
        'ApprovalStatus' => 'int',
        'ApprovalStatusDescription' => 'string',
        'Approved' => 'datetime',
        'Approver' => 'guid',
        'ApproverFullName' => 'string',
        'Created' => 'datetime',
        'Creator' => 'guid',
        'CreatorFullName' => 'string',
        'Currency' => 'string',
        'CustomField' => 'string',
        'DeliverTo' => 'guid',
        'DeliverToContactPerson' => 'guid',
        'DeliverToContactPersonFullName' => 'string',
        'DeliverToName' => 'string',
        'DeliveryAddress' => 'guid',
        'DeliveryDate' => 'datetime',
        'DeliveryStatus' => 'int',
        'DeliveryStatusDescription' => 'string',
        'Description' => 'string',
        'Discount' => 'float',
        'Division' => 'int',
        'Document' => 'guid',
        'DocumentNumber' => 'int',
        'DocumentSubject' => 'string',
        'ID' => 'guid',
        'IncotermAddress' => 'string',
        'IncotermCode' => 'string',
        'IncotermVersion' => 'int',
        'InvoiceStatus' => 'int',
        'InvoiceStatusDescription' => 'string',
        'InvoiceTo' => 'guid',
        'InvoiceToContactPerson' => 'guid',
        'InvoiceToContactPersonFullName' => 'string',
        'InvoiceToName' => 'string',
        'Modified' => 'datetime',
        'Modifier' => 'guid',
        'ModifierFullName' => 'string',
        'Notes' => 'string',
        'OrderDate' => 'datetime',
        'OrderedBy' => 'guid',
        'OrderedByContactPerson' => 'guid',
        'OrderedByContactPersonFullName' => 'string',
        'OrderedByName' => 'string',
        'OrderID' => 'guid',
        'OrderNumber' => 'int',
        'PaymentCondition' => 'string',
        'PaymentConditionDescription' => 'string',
        'PaymentReference' => 'string',
        'Project' => 'guid',
        'ProjectCode' => 'string',
        'ProjectDescription' => 'string',
        'Remarks' => 'string',
        'SalesChannel' => 'guid',
        'SalesChannelCode' => 'string',
        'SalesChannelDescription' => 'string',
        'Salesperson' => 'guid',
        'SalespersonFullName' => 'string',
        'SelectionCode' => 'guid',
        'SelectionCodeCode' => 'string',
        'SelectionCodeDescription' => 'string',
        'ShippingMethod' => 'guid',
        'ShippingMethodCode' => 'string',
        'ShippingMethodDescription' => 'string',
        'Status' => 'int',
        'StatusDescription' => 'string',
        'VATAmount' => 'float',
        'VATCode' => 'string',
        'VATCodeDescription' => 'string',
        'WarehouseCode' => 'string',
        'WarehouseDescription' => 'string',
        'WarehouseID' => 'guid',
        'YourRef' => 'string',
    ];
}
