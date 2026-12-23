<?php

declare(strict_types=1);

namespace Pdik\ExactOnline\Entities\Sync;

use Carbon\CarbonImmutable;
use Pdik\ExactOnline\Entities\Entity;

/**
 * /api/v1/{division}/sync/SalesOrder/SalesOrderLines (GET)
 *
 * @see https://start.exactonline.nl/docs/HlpRestAPIResourcesDetails.aspx?name=SyncSalesOrderSalesOrderLines
 *
 * @property int|null $Timestamp Timestamp
 * @property float|null $AmountDC Amount in the default currency of the company
 * @property float|null $AmountFC Amount in the currency of the transaction
 * @property string|null $CostCenter Reference to Cost center
 * @property string|null $CostCenterDescription Description of CostCenter
 * @property float|null $CostPriceFC Item cost price
 * @property string|null $CostUnit Reference to Cost unit
 * @property string|null $CostUnitDescription Description of CostUnit
 * @property CarbonImmutable|null $Created Creation date
 * @property string|null $Creator User ID of creator
 * @property string|null $CreatorFullName Name of creator
 * @property string|null $CustomerItemCode Code the customer uses for this item
 * @property string|null $CustomField Custom field endpoint. Provided only for the Exact Online Premium users.
 * @property CarbonImmutable|null $DeliveryDate Delivery date of this line
 * @property int|null $DeliveryStatus Shipping status of the sales order line. 12=Open, 20=Partial, 21=Complete, 45=Cancelled
 * @property string|null $DeliveryStatusDescription Description of DeliveryStatus
 * @property string|null $Description Description
 * @property float|null $Discount Discount given on the default price. Discount = (DefaultPrice of Item - PriceItem in line) / DefaultPrice of Item
 * @property int|null $Division Division code
 * @property string|null $ID Primary key
 * @property int|null $InvoiceStatus Invoice status of the sales order line. 12=Open, 20=Partial, 21=Complete, 45=Cancelled
 * @property string|null $InvoiceStatusDescription Description of InvoiceStatus
 * @property string|null $Item Reference to the item that is sold in this sales order line
 * @property string|null $ItemCode Code of Item
 * @property string|null $ItemDescription Description of Item
 * @property string|null $ItemVersion Item Version
 * @property string|null $ItemVersionDescription Description of Item Version
 * @property int|null $LineNumber Line number
 * @property float|null $Margin Sales margin of the sales order line
 * @property CarbonImmutable|null $Modified Last modified date
 * @property string|null $Modifier User ID of modifier
 * @property string|null $ModifierFullName Name of modifier
 * @property float|null $NetPrice Net price of the sales order line
 * @property string|null $Notes Extra notes
 * @property string|null $OrderID The OrderID identifies the sales order. All the lines of a sales order have the same OrderID
 * @property int|null $OrderNumber Number of sales order
 * @property string|null $Pricelist Price list
 * @property string|null $PricelistDescription Description of Pricelist
 * @property string|null $Project The project to which the sales order line is linked. The project can be different per line. Sometimes also the project in the header is fill...
 * @property string|null $ProjectCode Code of Project
 * @property string|null $ProjectDescription Description of Project
 * @property string|null $PurchaseOrder Purchase order that is linked to the sales order
 * @property string|null $PurchaseOrderLine Purchase order line of the purchase order that is linked to the sales order
 * @property int|null $PurchaseOrderLineNumber Number of the purchase order line
 * @property int|null $PurchaseOrderNumber Number of the purchase order
 * @property float|null $Quantity The number of items sold in default units. The quantity shown in the entry screen is Quantity * UnitFactor. Positive quantity = Sales order...
 * @property float|null $QuantityDelivered The number of items delivered
 * @property float|null $QuantityInvoiced The number of items invoiced
 * @property string|null $ShopOrder Reference to ShopOrder
 * @property int|null $ShopOrderNumber Number of shop order
 * @property int|null $Status The status of the sales order line. 12 = Open, 20 = Partial, 21 = Complete, 45 = Cancelled.
 * @property string|null $StatusDescription Description of Status
 * @property string|null $UnitCode Code of item unit
 * @property string|null $UnitDescription Description of Unit
 * @property float|null $UnitPrice Price per unit in the currency of the transaction
 * @property int|null $UseDropShipment Indicates if drop shipment is used (delivery directly to customer, invoice to wholesaler)
 * @property float|null $VATAmount VAT amount in the currency of the transaction
 * @property string|null $VATCode VAT code
 * @property string|null $VATCodeDescription Description of VATCode
 * @property float|null $VATPercentage The vat percentage of the VAT code. This is the percentage at the moment the sales order is created. It's also used for the default calculat...
 */
class SalesOrderLine extends Entity
{
    public const string PATH = 'sync/SalesOrder/SalesOrderLines';

    public const array METHODS = ['GET'];

    public const array KEY = ['Timestamp'];

    public const ?string SCOPE = 'sales-orders';

    public const array TYPES = [
        'Timestamp' => 'int64',
        'AmountDC' => 'float',
        'AmountFC' => 'float',
        'CostCenter' => 'string',
        'CostCenterDescription' => 'string',
        'CostPriceFC' => 'float',
        'CostUnit' => 'string',
        'CostUnitDescription' => 'string',
        'Created' => 'datetime',
        'Creator' => 'guid',
        'CreatorFullName' => 'string',
        'CustomerItemCode' => 'string',
        'CustomField' => 'string',
        'DeliveryDate' => 'datetime',
        'DeliveryStatus' => 'int',
        'DeliveryStatusDescription' => 'string',
        'Description' => 'string',
        'Discount' => 'float',
        'Division' => 'int',
        'ID' => 'guid',
        'InvoiceStatus' => 'int',
        'InvoiceStatusDescription' => 'string',
        'Item' => 'guid',
        'ItemCode' => 'string',
        'ItemDescription' => 'string',
        'ItemVersion' => 'guid',
        'ItemVersionDescription' => 'string',
        'LineNumber' => 'int',
        'Margin' => 'float',
        'Modified' => 'datetime',
        'Modifier' => 'guid',
        'ModifierFullName' => 'string',
        'NetPrice' => 'float',
        'Notes' => 'string',
        'OrderID' => 'guid',
        'OrderNumber' => 'int',
        'Pricelist' => 'guid',
        'PricelistDescription' => 'string',
        'Project' => 'guid',
        'ProjectCode' => 'string',
        'ProjectDescription' => 'string',
        'PurchaseOrder' => 'guid',
        'PurchaseOrderLine' => 'guid',
        'PurchaseOrderLineNumber' => 'int',
        'PurchaseOrderNumber' => 'int',
        'Quantity' => 'float',
        'QuantityDelivered' => 'float',
        'QuantityInvoiced' => 'float',
        'ShopOrder' => 'guid',
        'ShopOrderNumber' => 'int',
        'Status' => 'int',
        'StatusDescription' => 'string',
        'UnitCode' => 'string',
        'UnitDescription' => 'string',
        'UnitPrice' => 'float',
        'UseDropShipment' => 'int',
        'VATAmount' => 'float',
        'VATCode' => 'string',
        'VATCodeDescription' => 'string',
        'VATPercentage' => 'float',
    ];
}
