<?php

declare(strict_types=1);

namespace Pdik\ExactOnline\Entities\Sync;

use Carbon\CarbonImmutable;
use Pdik\ExactOnline\Entities\Entity;

/**
 * /api/v1/{division}/sync/SalesInvoice/SalesInvoices (GET)
 *
 * @see https://start.exactonline.nl/docs/HlpRestAPIResourcesDetails.aspx?name=SyncSalesInvoiceSalesInvoices
 *
 * @property int|null $Timestamp Timestamp
 * @property float|null $AmountDC Amount in the default currency of the company. For almost all lines this can be calculated like: AmountDC = AmountFC * RateFC
 * @property float|null $AmountDiscount Discount amount in the default currency of the company. Only supported for header
 * @property float|null $AmountDiscountExclVat Discount amount exclude VAT in the default currency of the company. Only supported for header
 * @property float|null $AmountFC For normal lines it's the amount excluding VAT
 * @property float|null $AmountFCExclVat Sum of all lines, excluding VAT. Only supported for header
 * @property string|null $CostCenter Reference to Cost center
 * @property string|null $CostCenterDescription Description of CostCenter
 * @property string|null $CostUnit Reference to Cost unit
 * @property string|null $CostUnitDescription Description of CostUnit
 * @property CarbonImmutable|null $Created Creation date
 * @property string|null $Creator User ID of creator
 * @property string|null $CreatorFullName Name of creator
 * @property string|null $Currency Currency for the invoice. Default this is the currency of the administration
 * @property string|null $CustomerItemCode Code the customer uses for this item
 * @property string|null $CustomField Custom field endpoint. Provided only for the Exact Online Premium users.
 * @property string|null $DeliverTo Delivery account for invoice
 * @property string|null $DeliverToAddress Address of delivery as per invoice delivery account
 * @property string|null $DeliverToContactPerson Delivery account person for invoice
 * @property string|null $DeliverToContactPersonFullName Name of delivery account's contact person as per invoice
 * @property string|null $DeliverToName Name of the delivery account's customer as per invoice
 * @property CarbonImmutable|null $DeliveryDate Delivery date of an item in a sales invoice. This is used for VAT on prepayments, only if sales order is not used in the license.
 * @property string|null $Description Description. Can be different for header and lines
 * @property float|null $Discount Discount given on the default price. Discount = (DefaultPrice of Item - PriceItem in line) / DefaultPrice of Item
 * @property int|null $DiscountType Leading field of total discount. 1=Discount percentage, 2=Discount amount excl. VAT, 3=Discount amount incl. VAT, 4=Total amount excl. VAT,...
 * @property int|null $Division Division code
 * @property string|null $Document Document that is manually linked to the invoice
 * @property int|null $DocumentNumber Number of the document
 * @property string|null $DocumentSubject Subject of the document
 * @property CarbonImmutable|null $DueDate The due date for payments. This date is calculated based on the EntryDate and the Paymentcondition
 * @property string|null $Employee Link to Employee originating from time and cost transactions
 * @property string|null $EmployeeFullName Name of employee
 * @property CarbonImmutable|null $EndTime EndTime is used to store the last date of a period. EndTime is used in combination with StartTime
 * @property float|null $ExtraDutyAmountFC Extra duty amount in the currency of the transaction. Both extra duty amount and VAT amount need to be specified in order to differ this pro...
 * @property float|null $ExtraDutyPercentage Extra duty percentage
 * @property float|null $GAccountAmountFC A positive value of the amount indicates that the amount is to be paid by the customer to your G bank account.In case of a credit invoice th...
 * @property string|null $GLAccount The GL Account of the sales invoice line. This field is mandatory. This field is generated based on the revenue account of the item (or the...
 * @property string|null $GLAccountDescription Description of GLAccount
 * @property string|null $ID Primary key
 * @property string|null $IncotermAddress Address of Incoterm
 * @property string|null $IncotermCode Code of Incoterm
 * @property int|null $IncotermVersion Version of Incoterm Supported version for Incoterms : 2010, 2020
 * @property CarbonImmutable|null $InvoiceDate Official date for the invoice. When the invoice is entered it's equal to the field 'EntryDate'. During the printing process the invoice date...
 * @property string|null $InvoiceID The InvoiceID identifies the sales invoice. All the lines of a sales invoice have the same InvoiceID
 * @property int|null $InvoiceNumber Assigned at entry or at printing depending on setting. The number assigned is based on the freenumbers as defined for the Journal. When prin...
 * @property string|null $InvoiceTo Reference to the Customer who will receive the invoice
 * @property string|null $InvoiceToContactPerson Reference to the Contact person of the customer who will receive the invoice
 * @property string|null $InvoiceToContactPersonFullName Name of the contact person of the customer who will receive the invoice
 * @property string|null $InvoiceToName Name of the customer who will receive the invoice
 * @property bool|null $IsExtraDuty Indicates whether the invoice has extra duty
 * @property string|null $Item Reference to the item that is sold in this sales invoice line
 * @property string|null $ItemCode Item code
 * @property string|null $ItemDescription Description of Item
 * @property string|null $Journal The journal code. Every invoice should be linked to a sales journal
 * @property string|null $JournalDescription Description of Journal
 * @property int|null $LineNumber Indicates the sequence of the lines within one invoice
 * @property CarbonImmutable|null $Modified Last modified date
 * @property string|null $Modifier User ID of modifier
 * @property string|null $ModifierFullName Name of modifier
 * @property float|null $NetPrice Net price of the sales invoice line
 * @property string|null $Notes Extra notes
 * @property CarbonImmutable|null $OrderDate Order date
 * @property string|null $OrderedBy Customer who ordered the invoice
 * @property string|null $OrderedByContactPerson Contact person of customer who ordered the invoice
 * @property string|null $OrderedByContactPersonFullName Name of contact person of customer who ordered the invoice
 * @property string|null $OrderedByName Name of customer who ordered the invoice
 * @property int|null $OrderNumber Number to identify the order. By default the number is based on a setting for the first free number, but you can post your own number.
 * @property string|null $PaymentCondition The payment condition used for due date and discount calculation
 * @property string|null $PaymentConditionDescription Description of PaymentCondition
 * @property string|null $PaymentReference Payment reference for sales invoice
 * @property string|null $Pricelist Price list
 * @property string|null $PricelistDescription Description of Pricelist
 * @property string|null $Project The project to which the sales transaction line is linked. The project can be different per line. Sometimes also the project in the header i...
 * @property string|null $ProjectDescription Description of Project
 * @property string|null $ProjectWBS WBS linked to the sales invoice
 * @property string|null $ProjectWBSDescription Description of WBS
 * @property float|null $Quantity The number of items sold in default units. The quantity shown in the entry screen is Quantity * UnitFactor
 * @property string|null $Remarks Extra remarks
 * @property string|null $SalesChannel ID of Sales channel.
 * @property string|null $SalesChannelCode Code of Sales channel.
 * @property string|null $SalesChannelDescription Description of Sales channel.
 * @property string|null $SalesOrder Identifies the sales order this invoice line is based on
 * @property string|null $SalesOrderLine Identifies the sales order line this sales invoice line is based on
 * @property int|null $SalesOrderLineNumber Then line number of the sales order line on which this invoice line is based on
 * @property int|null $SalesOrderNumber The order number of the sales order on which this invoice line is based on
 * @property string|null $Salesperson Sales representative
 * @property string|null $SalespersonFullName Name of sales representative
 * @property int|null $StarterSalesInvoiceStatus Starter Sales invoice status (for starter functionality)
 * @property string|null $StarterSalesInvoiceStatusDescription Description of StarterSalesInvoiceStatus
 * @property CarbonImmutable|null $StartTime StartTime is used to store the first date of a period. StartTime is used in combination with EndTime
 * @property int|null $Status The status of the entry. 10 = draft. During the creation of an invoice draft records occur in the draft modus if during an invoice a new pag...
 * @property string|null $StatusDescription Description of Status
 * @property string|null $Subscription When generating invoices from subscriptions, this field records the link between invoice lines and subscription lines
 * @property string|null $SubscriptionDescription Description of subscription line
 * @property string|null $TaxSchedule Obsolete
 * @property string|null $TaxScheduleCode Obsolete
 * @property string|null $TaxScheduleDescription Obsolete
 * @property int|null $Type Indicates the type of invoice Values: 8020 - Sales invoices, 8021 - Sales credit note, 8023 - Direct sales invoice, 8024 - Direct credit not...
 * @property string|null $TypeDescription Description of the type
 * @property string|null $UnitCode Code of Unit
 * @property string|null $UnitDescription Description of Unit
 * @property float|null $UnitPrice Price per unit
 * @property float|null $VATAmountDC VAT amount in the default currency of the company
 * @property float|null $VATAmountFC VAT amount in the currency of the transaction
 * @property string|null $VATCode The VAT code that is used when the invoice is registered
 * @property string|null $VATCodeDescription Description of VATCode
 * @property float|null $VATPercentage The vat percentage of the VAT code. This is the percentage at the moment the invoice is created. It's also used for the default calculation...
 * @property string|null $Warehouse Mandatory for direct sales invoice/credit note, cannot be set for normal sales invoice/credit note.
 * @property float|null $WithholdingTaxAmountFC Withholding tax amount applied to sales invoice. Not supported in The Netherlands.
 * @property float|null $WithholdingTaxBaseAmount Withholding tax base amount to calculate withholding amount. Not supported in The Netherlands.
 * @property float|null $WithholdingTaxPercentage Withholding tax percentage applied to sales invoice. Not supported in The Netherlands.
 * @property string|null $YourRef The invoice number of the customer
 */
class SalesInvoice extends Entity
{
    public const string PATH = 'sync/SalesInvoice/SalesInvoices';

    public const array METHODS = ['GET'];

    public const array KEY = ['Timestamp'];

    public const ?string SCOPE = 'sales-invoices';

    public const array TYPES = [
        'Timestamp' => 'int64',
        'AmountDC' => 'float',
        'AmountDiscount' => 'float',
        'AmountDiscountExclVat' => 'float',
        'AmountFC' => 'float',
        'AmountFCExclVat' => 'float',
        'CostCenter' => 'string',
        'CostCenterDescription' => 'string',
        'CostUnit' => 'string',
        'CostUnitDescription' => 'string',
        'Created' => 'datetime',
        'Creator' => 'guid',
        'CreatorFullName' => 'string',
        'Currency' => 'string',
        'CustomerItemCode' => 'string',
        'CustomField' => 'string',
        'DeliverTo' => 'guid',
        'DeliverToAddress' => 'guid',
        'DeliverToContactPerson' => 'guid',
        'DeliverToContactPersonFullName' => 'string',
        'DeliverToName' => 'string',
        'DeliveryDate' => 'datetime',
        'Description' => 'string',
        'Discount' => 'float',
        'DiscountType' => 'int',
        'Division' => 'int',
        'Document' => 'guid',
        'DocumentNumber' => 'int',
        'DocumentSubject' => 'string',
        'DueDate' => 'datetime',
        'Employee' => 'guid',
        'EmployeeFullName' => 'string',
        'EndTime' => 'datetime',
        'ExtraDutyAmountFC' => 'float',
        'ExtraDutyPercentage' => 'float',
        'GAccountAmountFC' => 'float',
        'GLAccount' => 'guid',
        'GLAccountDescription' => 'string',
        'ID' => 'guid',
        'IncotermAddress' => 'string',
        'IncotermCode' => 'string',
        'IncotermVersion' => 'int',
        'InvoiceDate' => 'datetime',
        'InvoiceID' => 'guid',
        'InvoiceNumber' => 'int',
        'InvoiceTo' => 'guid',
        'InvoiceToContactPerson' => 'guid',
        'InvoiceToContactPersonFullName' => 'string',
        'InvoiceToName' => 'string',
        'IsExtraDuty' => 'bool',
        'Item' => 'guid',
        'ItemCode' => 'string',
        'ItemDescription' => 'string',
        'Journal' => 'string',
        'JournalDescription' => 'string',
        'LineNumber' => 'int',
        'Modified' => 'datetime',
        'Modifier' => 'guid',
        'ModifierFullName' => 'string',
        'NetPrice' => 'float',
        'Notes' => 'string',
        'OrderDate' => 'datetime',
        'OrderedBy' => 'guid',
        'OrderedByContactPerson' => 'guid',
        'OrderedByContactPersonFullName' => 'string',
        'OrderedByName' => 'string',
        'OrderNumber' => 'int',
        'PaymentCondition' => 'string',
        'PaymentConditionDescription' => 'string',
        'PaymentReference' => 'string',
        'Pricelist' => 'guid',
        'PricelistDescription' => 'string',
        'Project' => 'guid',
        'ProjectDescription' => 'string',
        'ProjectWBS' => 'guid',
        'ProjectWBSDescription' => 'string',
        'Quantity' => 'float',
        'Remarks' => 'string',
        'SalesChannel' => 'guid',
        'SalesChannelCode' => 'string',
        'SalesChannelDescription' => 'string',
        'SalesOrder' => 'guid',
        'SalesOrderLine' => 'guid',
        'SalesOrderLineNumber' => 'int',
        'SalesOrderNumber' => 'int',
        'Salesperson' => 'guid',
        'SalespersonFullName' => 'string',
        'StarterSalesInvoiceStatus' => 'int',
        'StarterSalesInvoiceStatusDescription' => 'string',
        'StartTime' => 'datetime',
        'Status' => 'int',
        'StatusDescription' => 'string',
        'Subscription' => 'guid',
        'SubscriptionDescription' => 'string',
        'TaxSchedule' => 'guid',
        'TaxScheduleCode' => 'string',
        'TaxScheduleDescription' => 'string',
        'Type' => 'int',
        'TypeDescription' => 'string',
        'UnitCode' => 'string',
        'UnitDescription' => 'string',
        'UnitPrice' => 'float',
        'VATAmountDC' => 'float',
        'VATAmountFC' => 'float',
        'VATCode' => 'string',
        'VATCodeDescription' => 'string',
        'VATPercentage' => 'float',
        'Warehouse' => 'guid',
        'WithholdingTaxAmountFC' => 'float',
        'WithholdingTaxBaseAmount' => 'float',
        'WithholdingTaxPercentage' => 'float',
        'YourRef' => 'string',
    ];
}
