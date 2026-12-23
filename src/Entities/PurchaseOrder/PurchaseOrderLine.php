<?php

declare(strict_types=1);

namespace Pdik\ExactOnline\Entities\PurchaseOrder;

use Carbon\CarbonImmutable;
use Pdik\ExactOnline\Entities\Entity;

/**
 * /api/v1/{division}/purchaseorder/PurchaseOrderLines (GET, POST, PUT, DELETE)
 *
 * @see https://start.exactonline.nl/docs/HlpRestAPIResourcesDetails.aspx?name=PurchaseOrderPurchaseOrderLines
 *
 * @property string|null $ID Primary key
 * @property float|null $AmountDC Amount in the default currency of the company
 * @property float|null $AmountFC Amount in the currency of the transaction
 * @property string|null $CostCenter Reference to Cost center
 * @property string|null $CostCenterDescription Description of CostCenter
 * @property string|null $CostUnit Reference to Cost unit
 * @property string|null $CostUnitDescription Description of CostUnit
 * @property CarbonImmutable|null $Created Creation date
 * @property string|null $Creator User ID of creator
 * @property string|null $CreatorFullName Name of creator
 * @property string|null $CustomField Custom field endpoint. Provided only for the Exact Online Premium users.
 * @property string|null $Description Description of the purchase order line
 * @property float|null $Discount Discount in percentage for item
 * @property int|null $Division Division code
 * @property string|null $Expense Expense related to the Work Breakdown Structure of the selected project. Only available with a professional service license
 * @property string|null $ExpenseDescription Description of expense. Only available with a professional service license
 * @property CarbonImmutable|null $From The date which the purchase order line starts
 * @property float|null $InStock The current stock level of items shown in stock unit. The information is displayed only for items with the stock property selected.
 * @property float|null $InvoicedQuantity Quantity of item that has been invoiced
 * @property int|null $IsBatchNumberItem Indicates that an Item is an batch item
 * @property int|null $IsSerialNumberItem Indicates that an Item is an serial item
 * @property string|null $Item Reference to the item for purchase order
 * @property string|null $ItemBarcode Barcode of the item (numeric string)
 * @property string|null $ItemBarcodeAdditional This is the barcode for the unit other than standard unit of the item. Only supported by the Premium for Wholesale & Distribution and Manufa...
 * @property string|null $ItemCode Item code
 * @property string|null $ItemDescription Description of item
 * @property bool|null $ItemDivisable Indicates if fractional quantities of the item can be used, for example quantity = 0.4
 * @property int|null $LineNumber Line number
 * @property CarbonImmutable|null $Modified Last modified date
 * @property string|null $Modifier User ID of modifier
 * @property string|null $ModifierFullName Name of modifier
 * @property float|null $NetPrice The net price is the unit price (VAT code taken into account) with any discount applied
 * @property string|null $Notes Notes
 * @property string|null $Project Reference to project. Only available with a professional service license
 * @property string|null $ProjectCode Project code. Only available with a professional service license
 * @property string|null $ProjectDescription Description of the project. Only available with a professional service license
 * @property float|null $ProjectedStock The current stock level + the planned quantity to be received - the planned quantity to deliver shown in stock unit.
 * @property string|null $PurchaseOrderID Identifies the purchase order. All the lines of a purchase order have the same PurchaseOrderID
 * @property float|null $Quantity Quantity in item units
 * @property float|null $QuantityInPurchaseUnits Quantity in purchase units. Use this field when creating a purchase order
 * @property bool|null $Rebill Indicates whether the purchase order line needs to be rebilled. Only available with a professional service license
 * @property CarbonImmutable|null $ReceiptDate Date the goods are expected to be received
 * @property float|null $ReceivedQuantity Quantity of goods received
 * @property string|null $SalesOrder Sales order that is linked to a back to back sales order in purchase order. Show NULL if more than one sales order is linked to the purchase...
 * @property string|null $SalesOrderLine Sales order line of the sales order that Is linked to a back to back sales order in purchase order. Show NULL if more than one sales order i...
 * @property int|null $SalesOrderLineNumber Number of the sales order line. Show NULL if more than one sales order is linked to the purchase order line.
 * @property int|null $SalesOrderNumber Number of the sales order. Show NULL if more than one sales order is linked to the purchase order line.
 * @property string|null $ShopOrder Obsolete. Please use "ShopOrderMaterialPlans" or "ShopOrderRoutingStepPlans" property.
 * @property string|null $ShopOrderMaterialPlan Obsolete. Please use "ShopOrderMaterialPlans" property.
 * @property int|null $ShopOrderMaterialPlanLineNumber Obsolete. Please use "ShopOrderMaterialPlans" property.
 * @property mixed $ShopOrderMaterialPlans Collection of Shop order Material plans
 * @property int|null $ShopOrderNumber Obsolete. Please use "ShopOrderMaterialPlans" or "ShopOrderRoutingStepPlans" property.
 * @property string|null $ShopOrderRoutingStepPlan Obsolete. Please use "ShopOrderRoutingStepPlans" property.
 * @property int|null $ShopOrderRoutingStepPlanLineNumber Obsolete. Please use "ShopOrderRoutingStepPlans" property.
 * @property mixed $ShopOrderRoutingStepPlans Collection of Shop order Routing step plans
 * @property string|null $SupplierItemCode Code the supplier uses for this item
 * @property int|null $SupplierItemCopyRemarks Indicate if the notes content should be copied from SupplierItem's remarks. The default follows the CopyRemarks value from SupplierItem. Val...
 * @property CarbonImmutable|null $To The date which the purchase order line ends
 * @property string|null $Unit Code of item unit
 * @property string|null $UnitDescription Description of unit
 * @property float|null $UnitPrice Item price per purchase unit
 * @property float|null $VATAmount Amount of VAT charges calculated from total amount and vat percentage
 * @property string|null $VATCode The VAT code used when the invoice was registered
 * @property string|null $VATDescription Description of vat code
 * @property float|null $VATPercentage The VAT percentage of the VAT code. This is the percentage at the moment the invoice is created. It's also used by the default calculation o...
 */
class PurchaseOrderLine extends Entity
{
    public const string PATH = 'purchaseorder/PurchaseOrderLines';

    public const array METHODS = ['GET', 'POST', 'PUT', 'DELETE'];

    public const ?string SCOPE = 'purchase-orders';

    public const bool WEBHOOK = true;

    public const array TYPES = [
        'ID' => 'guid',
        'AmountDC' => 'float',
        'AmountFC' => 'float',
        'CostCenter' => 'string',
        'CostCenterDescription' => 'string',
        'CostUnit' => 'string',
        'CostUnitDescription' => 'string',
        'Created' => 'datetime',
        'Creator' => 'guid',
        'CreatorFullName' => 'string',
        'CustomField' => 'string',
        'Description' => 'string',
        'Discount' => 'float',
        'Division' => 'int',
        'Expense' => 'guid',
        'ExpenseDescription' => 'string',
        'From' => 'datetime',
        'InStock' => 'float',
        'InvoicedQuantity' => 'float',
        'IsBatchNumberItem' => 'int',
        'IsSerialNumberItem' => 'int',
        'Item' => 'guid',
        'ItemBarcode' => 'string',
        'ItemBarcodeAdditional' => 'string',
        'ItemCode' => 'string',
        'ItemDescription' => 'string',
        'ItemDivisable' => 'bool',
        'LineNumber' => 'int',
        'Modified' => 'datetime',
        'Modifier' => 'guid',
        'ModifierFullName' => 'string',
        'NetPrice' => 'float',
        'Notes' => 'string',
        'Project' => 'guid',
        'ProjectCode' => 'string',
        'ProjectDescription' => 'string',
        'ProjectedStock' => 'float',
        'PurchaseOrderID' => 'guid',
        'Quantity' => 'float',
        'QuantityInPurchaseUnits' => 'float',
        'Rebill' => 'bool',
        'ReceiptDate' => 'datetime',
        'ReceivedQuantity' => 'float',
        'SalesOrder' => 'guid',
        'SalesOrderLine' => 'guid',
        'SalesOrderLineNumber' => 'int',
        'SalesOrderNumber' => 'int',
        'ShopOrder' => 'guid',
        'ShopOrderMaterialPlan' => 'guid',
        'ShopOrderMaterialPlanLineNumber' => 'int',
        'ShopOrderMaterialPlans' => 'mixed',
        'ShopOrderNumber' => 'int',
        'ShopOrderRoutingStepPlan' => 'guid',
        'ShopOrderRoutingStepPlanLineNumber' => 'int',
        'ShopOrderRoutingStepPlans' => 'mixed',
        'SupplierItemCode' => 'string',
        'SupplierItemCopyRemarks' => 'int',
        'To' => 'datetime',
        'Unit' => 'string',
        'UnitDescription' => 'string',
        'UnitPrice' => 'float',
        'VATAmount' => 'float',
        'VATCode' => 'string',
        'VATDescription' => 'string',
        'VATPercentage' => 'float',
    ];

    public const array REQUIRED = [
        'Item',
        'PurchaseOrderID',
        'QuantityInPurchaseUnits',
    ];

    public const array READ_ONLY = [
        'AmountDC',
        'AmountFC',
        'CostCenterDescription',
        'CostUnitDescription',
        'Created',
        'Creator',
        'CreatorFullName',
        'CustomField',
        'Division',
        'Expense',
        'ExpenseDescription',
        'InStock',
        'InvoicedQuantity',
        'IsBatchNumberItem',
        'IsSerialNumberItem',
        'ItemBarcode',
        'ItemBarcodeAdditional',
        'ItemCode',
        'ItemDescription',
        'ItemDivisable',
        'LineNumber',
        'Modified',
        'Modifier',
        'ModifierFullName',
        'ProjectCode',
        'ProjectDescription',
        'ProjectedStock',
        'Quantity',
        'ReceivedQuantity',
        'SalesOrder',
        'SalesOrderLine',
        'SalesOrderLineNumber',
        'SalesOrderNumber',
        'ShopOrder',
        'ShopOrderMaterialPlan',
        'ShopOrderMaterialPlanLineNumber',
        'ShopOrderMaterialPlans',
        'ShopOrderNumber',
        'ShopOrderRoutingStepPlan',
        'ShopOrderRoutingStepPlanLineNumber',
        'ShopOrderRoutingStepPlans',
        'SupplierItemCode',
        'SupplierItemCopyRemarks',
        'Unit',
        'UnitDescription',
        'VATAmount',
        'VATDescription',
    ];

    public const array CREATE_ONLY = [
        'ID',
    ];
}
