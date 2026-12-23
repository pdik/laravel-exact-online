<?php

declare(strict_types=1);

namespace Pdik\ExactOnline\Entities\Purchase;

use Carbon\CarbonImmutable;
use Pdik\ExactOnline\Entities\Entity;

/**
 * /api/v1/{division}/purchase/PurchaseInvoiceLines (GET, POST)
 *
 * @see https://start.exactonline.nl/docs/HlpRestAPIResourcesDetails.aspx?name=PurchasePurchaseInvoiceLines
 *
 * @property string|null $ID A guid that uniquely identifies the purchase invoice line.
 * @property float|null $Amount In a GET request the line amount is always returned excluding VAT in foreign currency. In a POST request the line amount has to be submitted...
 * @property string|null $CostCenter The code of the cost center that is linked to this invoice line.
 * @property string|null $CostUnit The code of the cost unit that is linked to this invoice line.
 * @property string|null $Currency The currency of the line amount. The total invoice amount and all individual line amounts are in the same currency.
 * @property string|null $CustomField Custom field endpoint. Provided only for the Exact Online Premium users.
 * @property string|null $Description Description of the invoice line.
 * @property float|null $Discount The discount given on the default price. A value of 0.1 translates to 10% discount.
 * @property string|null $Expense Expense related to the Work Breakdown Structure of the selected project. Only available with a professional service license
 * @property string|null $ExpenseDescription Description of expense. Only available with a professional service license
 * @property CarbonImmutable|null $From The date which the purchase invoice line starts. This field is only available for certain packages.
 * @property string|null $InvoiceID The unique identifier of the purchase invoice this line belongs to.
 * @property string|null $Item Guid that identifies the purchase item. In a POST request either the Item or the PurchaseOrderLine has to be supplied.
 * @property string|null $ItemUnit The default unit of the purchased item.
 * @property int|null $LineNumber The sequence number of the line.
 * @property CarbonImmutable|null $Modified The date and time the invoice line was last modified.
 * @property float|null $NetPrice The net price that has to be paid per unit. NetPrice = UnitPrice * (1.0 - Discount). Depending on the type of the VAT code the net price is...
 * @property string|null $Notes The user can enter notes related to the invoice line here.
 * @property string|null $Project The project linked to the purchase invoice line. This field is only applicable for Manufacturing and Professional Services.
 * @property string|null $PurchaseOrderLine Guid that identifies the purchase order line that is being invoiced. When doing a POST either the Item or the PurchaseOrderLine has to be su...
 * @property float|null $Quantity The number of purchased items in purchase units. The purchase unit is defined on the item card and it can also be found using the logistics/...
 * @property float|null $QuantityInDefaultUnits The number of purchased items in default units. An item has both a default unit and a purchase unit, for example piece and box with a box co...
 * @property bool|null $Rebill Indicates whether the purchase invoice line needs to be rebilled. Only available with a professional service license
 * @property CarbonImmutable|null $To The date which the purchase invoice line ends. This field is only available for certain packages.
 * @property string|null $Unit The code of the unit in which the item is purchased. For example piece, box or kg. The value is taken from the purchase unit in the item car...
 * @property float|null $UnitPrice The default purchase price per unit. Depending on the type of the VAT code the unit price is including or excluding VAT.
 * @property float|null $VATAmount The VAT amount of the invoice line.
 * @property string|null $VATCode The VAT code used for the invoice line.
 * @property float|null $VATPercentage The VAT percentage.
 */
class PurchaseInvoiceLine extends Entity
{
    public const string PATH = 'purchase/PurchaseInvoiceLines';

    public const array METHODS = ['GET', 'POST'];

    public const ?string SCOPE = 'purchase-invoices';

    public const array TYPES = [
        'ID' => 'guid',
        'Amount' => 'float',
        'CostCenter' => 'string',
        'CostUnit' => 'string',
        'Currency' => 'string',
        'CustomField' => 'string',
        'Description' => 'string',
        'Discount' => 'float',
        'Expense' => 'guid',
        'ExpenseDescription' => 'string',
        'From' => 'datetime',
        'InvoiceID' => 'guid',
        'Item' => 'guid',
        'ItemUnit' => 'string',
        'LineNumber' => 'int',
        'Modified' => 'datetime',
        'NetPrice' => 'float',
        'Notes' => 'string',
        'Project' => 'guid',
        'PurchaseOrderLine' => 'guid',
        'Quantity' => 'float',
        'QuantityInDefaultUnits' => 'float',
        'Rebill' => 'bool',
        'To' => 'datetime',
        'Unit' => 'string',
        'UnitPrice' => 'float',
        'VATAmount' => 'float',
        'VATCode' => 'string',
        'VATPercentage' => 'float',
    ];

    public const array READ_ONLY = [
        'Currency',
        'CustomField',
        'ExpenseDescription',
        'InvoiceID',
        'ItemUnit',
        'LineNumber',
        'Modified',
        'QuantityInDefaultUnits',
        'Unit',
        'VATPercentage',
    ];
}
