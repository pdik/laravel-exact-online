<?php

declare(strict_types=1);

namespace Pdik\ExactOnline\Entities\SalesInvoice;

use Carbon\CarbonImmutable;
use Pdik\ExactOnline\Entities\Entity;

/**
 * /api/v1/{division}/salesinvoice/SalesInvoiceLines (GET, POST, PUT, DELETE)
 *
 * @see https://start.exactonline.nl/docs/HlpRestAPIResourcesDetails.aspx?name=SalesInvoiceSalesInvoiceLines
 *
 * @property string|null $ID Primary key
 * @property float|null $AmountDC Amount in the default currency of the company. For almost all lines this can be calculated like: AmountDC = AmountFC * RateFC
 * @property float|null $AmountFC For normal lines it's the amount excluding VAT
 * @property string|null $CostCenter Reference to Cost center
 * @property string|null $CostCenterDescription Description of CostCenter
 * @property string|null $CostUnit Reference to Cost unit
 * @property string|null $CostUnitDescription Description of CostUnit
 * @property string|null $CustomerItemCode Code the customer uses for this item
 * @property string|null $CustomField Custom field endpoint. Provided only for the Exact Online Premium users.
 * @property CarbonImmutable|null $DeliveryDate Delivery date of an item in a sales invoice. This is used for VAT on prepayments, only if sales order is not used in the license.
 * @property string|null $Description Description. Can be different for header and lines
 * @property float|null $Discount Discount given on the default price. Discount = (DefaultPrice of Item - PriceItem in line) / DefaultPrice of Item
 * @property int|null $Division Division code
 * @property string|null $Employee Link to Employee originating from time and cost transactions
 * @property string|null $EmployeeFullName Name of employee
 * @property CarbonImmutable|null $EndTime EndTime is used to store the last date of a period. EndTime is used in combination with StartTime
 * @property float|null $ExtraDutyAmountFC Extra duty amount in the currency of the transaction. Both extra duty amount and VAT amount need to be specified in order to differ this pro...
 * @property float|null $ExtraDutyPercentage Extra duty percentage
 * @property string|null $GLAccount The GL Account of the sales invoice line. This field is mandatory. This field is generated based on the revenue account of the item (or the...
 * @property string|null $GLAccountDescription Description of GLAccount
 * @property string|null $InvoiceID The InvoiceID identifies the sales invoice. All the lines of a sales invoice have the same InvoiceID
 * @property string|null $Item Reference to the item that is sold in this sales invoice line
 * @property string|null $ItemCode Item code
 * @property string|null $ItemDescription Description of Item
 * @property int|null $LineNumber Indicates the sequence of the lines within one invoice
 * @property float|null $NetPrice Net price of the sales invoice line
 * @property string|null $Notes Extra notes
 * @property string|null $Pricelist Price list
 * @property string|null $PricelistDescription Description of Pricelist
 * @property string|null $Project The project to which the sales transaction line is linked. The project can be different per line. Sometimes also the project in the header i...
 * @property string|null $ProjectDescription Description of Project
 * @property string|null $ProjectWBS WBS linked to the sales invoice
 * @property string|null $ProjectWBSDescription Description of WBS
 * @property float|null $Quantity The number of items sold in default units. The quantity shown in the entry screen is Quantity * UnitFactor
 * @property string|null $SalesOrder Identifies the sales order this invoice line is based on
 * @property string|null $SalesOrderLine Identifies the sales order line this sales invoice line is based on
 * @property int|null $SalesOrderLineNumber Then line number of the sales order line on which this invoice line is based on
 * @property int|null $SalesOrderNumber The order number of the sales order on which this invoice line is based on
 * @property CarbonImmutable|null $StartTime StartTime is used to store the first date of a period. StartTime is used in combination with EndTime
 * @property string|null $Subscription When generating invoices from subscriptions, this field records the link between invoice lines and subscription lines
 * @property string|null $SubscriptionDescription Description of subscription line
 * @property string|null $TaxSchedule Obsolete
 * @property string|null $TaxScheduleCode Obsolete
 * @property string|null $TaxScheduleDescription Obsolete
 * @property string|null $UnitCode Code of Unit
 * @property string|null $UnitDescription Description of Unit
 * @property float|null $UnitPrice Price per unit
 * @property float|null $VATAmountDC VAT amount in the default currency of the company
 * @property float|null $VATAmountFC VAT amount in the currency of the transaction
 * @property string|null $VATCode The VAT code that is used when the invoice is registered
 * @property string|null $VATCodeDescription Description of VATCode
 * @property float|null $VATPercentage The vat percentage of the VAT code. This is the percentage at the moment the invoice is created. It's also used for the default calculation...
 */
class SalesInvoiceLine extends Entity
{
    public const string PATH = 'salesinvoice/SalesInvoiceLines';

    public const array METHODS = ['GET', 'POST', 'PUT', 'DELETE'];

    public const ?string SCOPE = 'sales-invoices';

    public const bool WEBHOOK = true;

    public const array TYPES = [
        'ID' => 'guid',
        'AmountDC' => 'float',
        'AmountFC' => 'float',
        'CostCenter' => 'string',
        'CostCenterDescription' => 'string',
        'CostUnit' => 'string',
        'CostUnitDescription' => 'string',
        'CustomerItemCode' => 'string',
        'CustomField' => 'string',
        'DeliveryDate' => 'datetime',
        'Description' => 'string',
        'Discount' => 'float',
        'Division' => 'int',
        'Employee' => 'guid',
        'EmployeeFullName' => 'string',
        'EndTime' => 'datetime',
        'ExtraDutyAmountFC' => 'float',
        'ExtraDutyPercentage' => 'float',
        'GLAccount' => 'guid',
        'GLAccountDescription' => 'string',
        'InvoiceID' => 'guid',
        'Item' => 'guid',
        'ItemCode' => 'string',
        'ItemDescription' => 'string',
        'LineNumber' => 'int',
        'NetPrice' => 'float',
        'Notes' => 'string',
        'Pricelist' => 'guid',
        'PricelistDescription' => 'string',
        'Project' => 'guid',
        'ProjectDescription' => 'string',
        'ProjectWBS' => 'guid',
        'ProjectWBSDescription' => 'string',
        'Quantity' => 'float',
        'SalesOrder' => 'guid',
        'SalesOrderLine' => 'guid',
        'SalesOrderLineNumber' => 'int',
        'SalesOrderNumber' => 'int',
        'StartTime' => 'datetime',
        'Subscription' => 'guid',
        'SubscriptionDescription' => 'string',
        'TaxSchedule' => 'guid',
        'TaxScheduleCode' => 'string',
        'TaxScheduleDescription' => 'string',
        'UnitCode' => 'string',
        'UnitDescription' => 'string',
        'UnitPrice' => 'float',
        'VATAmountDC' => 'float',
        'VATAmountFC' => 'float',
        'VATCode' => 'string',
        'VATCodeDescription' => 'string',
        'VATPercentage' => 'float',
    ];

    public const array REQUIRED = [
        'GLAccount',
        'InvoiceID',
        'Item',
    ];

    public const array READ_ONLY = [
        'AmountDC',
        'CostCenterDescription',
        'CostUnitDescription',
        'CustomerItemCode',
        'CustomField',
        'Division',
        'EmployeeFullName',
        'GLAccountDescription',
        'ItemCode',
        'ItemDescription',
        'LineNumber',
        'PricelistDescription',
        'ProjectDescription',
        'ProjectWBSDescription',
        'SalesOrder',
        'SalesOrderLine',
        'SalesOrderLineNumber',
        'SalesOrderNumber',
        'Subscription',
        'SubscriptionDescription',
        'TaxScheduleCode',
        'TaxScheduleDescription',
        'UnitDescription',
        'VATCodeDescription',
    ];

    public const array CREATE_ONLY = [
        'ID',
    ];

    public const ?array FILTERABLE = [
        'ID',
        'CostCenter',
        'CostUnit',
        'Description',
        'Employee',
        'GLAccount',
        'InvoiceID',
        'Item',
        'LineNumber',
        'Pricelist',
        'Project',
        'SalesOrder',
        'SalesOrderLine',
        'Subscription',
        'TaxSchedule',
        'VATCode',
    ];
}
