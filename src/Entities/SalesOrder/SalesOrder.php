<?php

declare(strict_types=1);

namespace Pdik\ExactOnline\Entities\SalesOrder;

use Carbon\CarbonImmutable;
use Pdik\ExactOnline\Entities\Entity;

/**
 * /api/v1/{division}/salesorder/SalesOrders (GET, POST, PUT, DELETE)
 *
 * @see https://start.exactonline.nl/docs/HlpRestAPIResourcesDetails.aspx?name=SalesOrderSalesOrders
 *
 * @property string|null $OrderID Primary key
 * @property float|null $AmountDC Amount in the default currency of the company
 * @property float|null $AmountDiscount Discount amount in the default currency of the company
 * @property float|null $AmountDiscountExclVat Discount amount excluding VAT in the default currency of the company
 * @property float|null $AmountFC Amount in the currency of the transaction
 * @property float|null $AmountFCExclVat Amount exclude VAT in the currency of the transaction
 * @property int|null $ApprovalStatus Approval status of sales order. 0=Awaiting approval, 1=Automatically, 2=Approved. Approve a new sales order by giving value 2 if user has Sa...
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
 * @property CarbonImmutable|null $DeliveryDate Delivery date
 * @property int|null $DeliveryStatus Shipping status
 * @property string|null $DeliveryStatusDescription Description of DeliveryStatus
 * @property string|null $Description Description
 * @property float|null $Discount Discount percentage
 * @property int|null $Division Division code
 * @property string|null $Document Document that is manually linked to the sales order
 * @property int|null $DocumentNumber Number of the document
 * @property string|null $DocumentSubject Subject of the document
 * @property string|null $IncotermAddress Address of Incoterm
 * @property string|null $IncotermCode Code of Incoterm
 * @property int|null $IncotermVersion Version of Incoterm Supported version for Incoterms : 2010, 2020
 * @property int|null $InvoiceStatus Invoice status
 * @property string|null $InvoiceStatusDescription Description of InvoiceStatus
 * @property string|null $InvoiceTo Reference to the customer who will receive the invoice. For an existing sales order this value can not be changed.
 * @property string|null $InvoiceToContactPerson Reference to the contact person of the customer who will receive the invoice
 * @property string|null $InvoiceToContactPersonFullName Name of the contact person of the customer who will receive the invoice
 * @property string|null $InvoiceToName Name of the customer who will receive the invoice
 * @property CarbonImmutable|null $Modified Last modified date
 * @property string|null $Modifier User ID of modifier
 * @property string|null $ModifierFullName Name of modifier
 * @property CarbonImmutable|null $OrderDate Order date
 * @property string|null $OrderedBy Customer who ordered the sales order. For an existing sales order this value can not be changed.
 * @property string|null $OrderedByContactPerson Contact person of the customer who ordered the sales order
 * @property string|null $OrderedByContactPersonFullName Name of contact person of the customer who ordered the sales order
 * @property string|null $OrderedByName Name of the customer who ordered the sales order
 * @property int|null $OrderNumber Number of sales order
 * @property string|null $PaymentCondition The payment condition used for due date and discount calculation
 * @property string|null $PaymentConditionDescription Description of PaymentCondition
 * @property string|null $PaymentReference Payment reference for sales order
 * @property string|null $Remarks Extra remarks
 * @property string|null $SalesChannel ID of Sales channel.
 * @property string|null $SalesChannelCode Code of Sales channel
 * @property string|null $SalesChannelDescription Description of Sales channel
 * @property list<SalesOrderLine>|null $SalesOrderLines Collection of lines
 * @property list<SalesOrderOrderChargeLine>|null $SalesOrderOrderChargeLines Collection of order charge lines
 * @property string|null $Salesperson Sales representative
 * @property string|null $SalespersonFullName Name of sales representative
 * @property string|null $SelectionCode ID of selection code. Only supported by the Plus, Professional and Premium for Wholesale & Distribution and Manufacturing
 * @property string|null $SelectionCodeCode Code of selection code
 * @property string|null $SelectionCodeDescription Description of selection code
 * @property string|null $ServicePoint Service point for delivery. Only supported for Exact Online E-commerce
 * @property string|null $ShippingMethod ShippingMethod
 * @property string|null $ShippingMethodDescription Description of ShippingMethod
 * @property int|null $Status The status of the sales order. 12 = Open, 20 = Partial, 21 = Complete, 45 = Cancelled.
 * @property string|null $StatusDescription Description of Status
 * @property string|null $TaxSchedule Obsolete
 * @property string|null $TaxScheduleCode Obsolete
 * @property string|null $TaxScheduleDescription Obsolete
 * @property string|null $WarehouseCode Code of Warehouse
 * @property string|null $WarehouseDescription Description of Warehouse
 * @property string|null $WarehouseID Warehouse. Only supported by the Plus, Professional and Premium editions for Wholesale & Distribution and Manufacturing
 * @property string|null $YourRef The reference number of the customer
 */
class SalesOrder extends Entity
{
    public const string PATH = 'salesorder/SalesOrders';

    public const array METHODS = ['GET', 'POST', 'PUT', 'DELETE'];

    public const array KEY = ['OrderID'];

    public const ?string SCOPE = 'sales-orders';

    public const bool WEBHOOK = true;

    public const array TYPES = [
        'OrderID' => 'guid',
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
        'OrderDate' => 'datetime',
        'OrderedBy' => 'guid',
        'OrderedByContactPerson' => 'guid',
        'OrderedByContactPersonFullName' => 'string',
        'OrderedByName' => 'string',
        'OrderNumber' => 'int',
        'PaymentCondition' => 'string',
        'PaymentConditionDescription' => 'string',
        'PaymentReference' => 'string',
        'Remarks' => 'string',
        'SalesChannel' => 'guid',
        'SalesChannelCode' => 'string',
        'SalesChannelDescription' => 'string',
        'Salesperson' => 'guid',
        'SalespersonFullName' => 'string',
        'SelectionCode' => 'guid',
        'SelectionCodeCode' => 'string',
        'SelectionCodeDescription' => 'string',
        'ServicePoint' => 'string',
        'ShippingMethod' => 'guid',
        'ShippingMethodDescription' => 'string',
        'Status' => 'int',
        'StatusDescription' => 'string',
        'TaxSchedule' => 'guid',
        'TaxScheduleCode' => 'string',
        'TaxScheduleDescription' => 'string',
        'WarehouseCode' => 'string',
        'WarehouseDescription' => 'string',
        'WarehouseID' => 'guid',
        'YourRef' => 'string',
    ];

    public const array RELATIONS = [
        'SalesOrderLines' => SalesOrderLine::class,
        'SalesOrderOrderChargeLines' => SalesOrderOrderChargeLine::class,
    ];

    public const array REQUIRED = [
        'OrderedBy',
        'SalesOrderLines',
    ];

    public const array READ_ONLY = [
        'AmountDC',
        'AmountFC',
        'AmountFCExclVat',
        'ApprovalStatusDescription',
        'Approved',
        'Approver',
        'ApproverFullName',
        'Created',
        'Creator',
        'CreatorFullName',
        'CustomField',
        'DeliverToContactPersonFullName',
        'DeliverToName',
        'DeliveryStatus',
        'DeliveryStatusDescription',
        'Division',
        'DocumentNumber',
        'DocumentSubject',
        'InvoiceStatus',
        'InvoiceStatusDescription',
        'InvoiceToContactPersonFullName',
        'InvoiceToName',
        'Modified',
        'Modifier',
        'ModifierFullName',
        'OrderedByContactPersonFullName',
        'OrderedByName',
        'PaymentConditionDescription',
        'SalesChannelCode',
        'SalesChannelDescription',
        'SalespersonFullName',
        'SelectionCodeCode',
        'SelectionCodeDescription',
        'ServicePoint',
        'ShippingMethodDescription',
        'Status',
        'StatusDescription',
        'TaxScheduleCode',
        'TaxScheduleDescription',
        'WarehouseCode',
        'WarehouseDescription',
    ];

    public const array CREATE_ONLY = [
        'OrderID',
        'SalesOrderLines',
        'SalesOrderOrderChargeLines',
    ];

    public const ?array FILTERABLE = [
        'OrderID',
        'ApprovalStatus',
        'Approver',
        'Created',
        'DeliverTo',
        'DeliverToContactPerson',
        'DeliveryAddress',
        'DeliveryDate',
        'DeliveryStatus',
        'Description',
        'Document',
        'InvoiceStatus',
        'InvoiceTo',
        'InvoiceToContactPerson',
        'Modified',
        'OrderDate',
        'OrderedBy',
        'OrderedByContactPerson',
        'OrderNumber',
        'PaymentReference',
        'Salesperson',
        'SelectionCode',
        'ShippingMethod',
        'Status',
        'TaxSchedule',
        'WarehouseID',
        'YourRef',
    ];
}
