<?php

declare(strict_types=1);

namespace Pdik\ExactOnline\Entities\Bulk;

use Carbon\CarbonImmutable;
use Pdik\ExactOnline\Entities\Entity;
use Pdik\ExactOnline\Entities\SalesInvoice\SalesInvoiceLine;

/**
 * /api/v1/{division}/bulk/SalesInvoice/SalesInvoices (GET)
 *
 * @see https://start.exactonline.nl/docs/HlpRestAPIResourcesDetails.aspx?name=BulkSalesInvoiceSalesInvoices
 *
 * @property string|null $InvoiceID Primary key
 * @property float|null $AmountDC For the header lines (LineNumber = 0) of an entry this is the SUM(AmountDC) of all lines
 * @property float|null $AmountDiscount Discount amount in the default currency of the company
 * @property float|null $AmountDiscountExclVat Discount amount exclude VAT in the default currency of the company
 * @property float|null $AmountFC For the header this is the sum of all lines, including VAT
 * @property float|null $AmountFCExclVat For the header this is the sum of all lines, excluding VAT
 * @property CarbonImmutable|null $Created Creation date
 * @property string|null $Creator User ID of creator
 * @property string|null $CreatorFullName Name of creator
 * @property string|null $Currency Currency for the invoice. Default this is the currency of the administration
 * @property string|null $DeliverTo Delivery account for invoice
 * @property string|null $DeliverToAddress Address of delivery as per invoice delivery account
 * @property string|null $DeliverToContactPerson Delivery account person for invoice
 * @property string|null $DeliverToContactPersonFullName Name of delivery account's contact person as per invoice
 * @property string|null $DeliverToName Name of the delivery account's customer as per invoice
 * @property string|null $Description Description. Can be different for header and lines
 * @property float|null $Discount Discount percentage
 * @property int|null $DiscountType Leading field of total discount. 1=Discount percentage, 2=Discount amount excl. VAT, 3=Discount amount incl. VAT, 4=Total amount excl. VAT,...
 * @property int|null $Division Division code
 * @property string|null $Document Document that is manually linked to the invoice
 * @property int|null $DocumentNumber Number of the document
 * @property string|null $DocumentSubject Subject of the document
 * @property CarbonImmutable|null $DueDate The due date for payments. This date is calculated based on the EntryDate and the Paymentcondition
 * @property float|null $ExtraDutyAmountFC Extra duty amount in the currency of the transaction. Both extra duty amount and VAT amount need to be specified in order to differ this pro...
 * @property float|null $GAccountAmountFC A positive value of the amount indicates that the amount is to be paid by the customer to your G bank account.In case of a credit invoice th...
 * @property string|null $IncotermAddress Address of Incoterm
 * @property string|null $IncotermCode Code of Incoterm
 * @property int|null $IncotermVersion Version of Incoterm Supported version for Incoterms : 2010, 2020
 * @property CarbonImmutable|null $InvoiceDate Official date for the invoice. When the invoice is entered it's equal to the field 'EntryDate'. During the printing process the invoice date...
 * @property int|null $InvoiceNumber Assigned at entry or at printing depending on setting. The number assigned is based on the freenumbers as defined for the Journal. When prin...
 * @property string|null $InvoiceTo Reference to the Customer who will receive the invoice
 * @property string|null $InvoiceToContactPerson Reference to the Contact person of the customer who will receive the invoice
 * @property string|null $InvoiceToContactPersonFullName Name of the contact person of the customer who will receive the invoice
 * @property string|null $InvoiceToName Name of the customer who will receive the invoice
 * @property bool|null $IsExtraDuty Indicates whether the invoice has extra duty
 * @property string|null $Journal The journal code. Every invoice should be linked to a sales journal
 * @property string|null $JournalDescription Description of Journal
 * @property CarbonImmutable|null $Modified Last modified date
 * @property string|null $Modifier User ID of modifier
 * @property string|null $ModifierFullName Name of modifier
 * @property CarbonImmutable|null $OrderDate Order date
 * @property string|null $OrderedBy Customer who ordered the invoice
 * @property string|null $OrderedByContactPerson Contact person of customer who ordered the invoice
 * @property string|null $OrderedByContactPersonFullName Name of contact person of customer who ordered the invoice
 * @property string|null $OrderedByName Name of customer who ordered the invoice
 * @property int|null $OrderNumber Number to identify the order. By default the number is based on a setting for the first free number, but you can post your own number.
 * @property string|null $PaymentCondition The payment condition used for due date and discount calculation
 * @property string|null $PaymentConditionDescription Description of PaymentCondition
 * @property string|null $PaymentReference Payment reference for sales invoice
 * @property string|null $Remarks Extra remarks
 * @property string|null $SalesChannel ID of Sales channel.
 * @property string|null $SalesChannelCode Code of Sales channel.
 * @property string|null $SalesChannelDescription Description of Sales channel.
 * @property list<SalesInvoiceLine>|null $SalesInvoiceLines Collection of lines
 * @property string|null $Salesperson Sales representative
 * @property string|null $SalespersonFullName Name of sales representative
 * @property string|null $SelectionCode ID of selection code. Only supported by the Plus, Professional and Premium for Wholesale & Distribution and Manufacturing
 * @property string|null $SelectionCodeCode Code of selection code
 * @property string|null $SelectionCodeDescription Description of selection code
 * @property string|null $ShippingMethod Shipping method ID
 * @property string|null $ShippingMethodCode Shipping method code
 * @property string|null $ShippingMethodDescription Shipping method description
 * @property int|null $StarterSalesInvoiceStatus Starter Sales invoice status (for starter functionality)
 * @property string|null $StarterSalesInvoiceStatusDescription Description of StarterSalesInvoiceStatus
 * @property int|null $Status The status of the entry. 10 = draft. During the creation of an invoice draft records occur in the draft modus if during an invoice a new pag...
 * @property string|null $StatusDescription Description of Status
 * @property string|null $TaxSchedule Obsolete
 * @property string|null $TaxScheduleCode Obsolete
 * @property string|null $TaxScheduleDescription Obsolete
 * @property int|null $Type Indicates the type of invoice Values: 8020 - Sales invoices, 8021 - Sales credit note, 8023 - Direct sales invoice, 8024 - Direct credit not...
 * @property string|null $TypeDescription Description of the type
 * @property float|null $VATAmountDC Total VAT amount in the default currency of the company
 * @property float|null $VATAmountFC Total VAT amount in the currency of the transaction
 * @property string|null $Warehouse Mandatory for direct sales invoice/credit note, cannot be set for normal sales invoice/credit note.
 * @property float|null $WithholdingTaxAmountFC Withholding tax amount applied to sales invoice. Not supported in The Netherlands.
 * @property float|null $WithholdingTaxBaseAmount Withholding tax base amount to calculate withholding amount. Not supported in The Netherlands.
 * @property float|null $WithholdingTaxPercentage Withholding tax percentage applied to sales invoice. Not supported in The Netherlands.
 * @property string|null $YourRef The invoice number of the customer
 */
class SalesInvoice extends Entity
{
    public const string PATH = 'bulk/SalesInvoice/SalesInvoices';

    public const array METHODS = ['GET'];

    public const array KEY = ['InvoiceID'];

    public const ?string SCOPE = 'sales-invoices';

    public const array TYPES = [
        'InvoiceID' => 'guid',
        'AmountDC' => 'float',
        'AmountDiscount' => 'float',
        'AmountDiscountExclVat' => 'float',
        'AmountFC' => 'float',
        'AmountFCExclVat' => 'float',
        'Created' => 'datetime',
        'Creator' => 'guid',
        'CreatorFullName' => 'string',
        'Currency' => 'string',
        'DeliverTo' => 'guid',
        'DeliverToAddress' => 'guid',
        'DeliverToContactPerson' => 'guid',
        'DeliverToContactPersonFullName' => 'string',
        'DeliverToName' => 'string',
        'Description' => 'string',
        'Discount' => 'float',
        'DiscountType' => 'int',
        'Division' => 'int',
        'Document' => 'guid',
        'DocumentNumber' => 'int',
        'DocumentSubject' => 'string',
        'DueDate' => 'datetime',
        'ExtraDutyAmountFC' => 'float',
        'GAccountAmountFC' => 'float',
        'IncotermAddress' => 'string',
        'IncotermCode' => 'string',
        'IncotermVersion' => 'int',
        'InvoiceDate' => 'datetime',
        'InvoiceNumber' => 'int',
        'InvoiceTo' => 'guid',
        'InvoiceToContactPerson' => 'guid',
        'InvoiceToContactPersonFullName' => 'string',
        'InvoiceToName' => 'string',
        'IsExtraDuty' => 'bool',
        'Journal' => 'string',
        'JournalDescription' => 'string',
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
        'ShippingMethod' => 'guid',
        'ShippingMethodCode' => 'string',
        'ShippingMethodDescription' => 'string',
        'StarterSalesInvoiceStatus' => 'int',
        'StarterSalesInvoiceStatusDescription' => 'string',
        'Status' => 'int',
        'StatusDescription' => 'string',
        'TaxSchedule' => 'guid',
        'TaxScheduleCode' => 'string',
        'TaxScheduleDescription' => 'string',
        'Type' => 'int',
        'TypeDescription' => 'string',
        'VATAmountDC' => 'float',
        'VATAmountFC' => 'float',
        'Warehouse' => 'guid',
        'WithholdingTaxAmountFC' => 'float',
        'WithholdingTaxBaseAmount' => 'float',
        'WithholdingTaxPercentage' => 'float',
        'YourRef' => 'string',
    ];

    public const array RELATIONS = [
        'SalesInvoiceLines' => SalesInvoiceLine::class,
    ];

    public const ?array FILTERABLE = [
        'InvoiceID',
        'Created',
        'DeliverTo',
        'DeliverToAddress',
        'DeliverToContactPerson',
        'Description',
        'Document',
        'InvoiceDate',
        'InvoiceNumber',
        'InvoiceTo',
        'InvoiceToContactPerson',
        'Journal',
        'Modified',
        'OrderedBy',
        'OrderedByContactPerson',
        'OrderNumber',
        'PaymentReference',
        'Salesperson',
        'SelectionCode',
        'Status',
        'TaxSchedule',
        'Type',
        'Warehouse',
        'YourRef',
    ];
}
