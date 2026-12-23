<?php

declare(strict_types=1);

namespace Pdik\ExactOnline\Entities\SalesEntry;

use Carbon\CarbonImmutable;
use Pdik\ExactOnline\Entities\Entity;

/**
 * /api/v1/{division}/salesentry/SalesEntries (GET, POST, PUT, DELETE)
 *
 * @see https://start.exactonline.nl/docs/HlpRestAPIResourcesDetails.aspx?name=SalesEntrySalesEntries
 *
 * @property string|null $EntryID The unique ID of the entry. Via this ID all transaction lines of a single entry can be retrieved
 * @property float|null $AmountDC Amount in the default currency of the company. For the header lines (LineNumber = 0) of an entry this is the SUM(AmountDC) of all lines
 * @property float|null $AmountFC Amount in the currency of the transaction. For the header this is the sum of all lines, including VAT
 * @property int|null $BatchNumber The number of the batch of entries. Normally a batch consists of multiple entries. Batchnumbers are filled for invoices created by: - Fixed...
 * @property CarbonImmutable|null $Created Creation date
 * @property string|null $Creator User ID of creator
 * @property string|null $CreatorFullName Name of creator
 * @property string|null $Currency Currency for the invoice. By default this is the currency of the administration
 * @property string|null $Customer Reference to customer (account)
 * @property string|null $CustomerName Name of customer
 * @property string|null $CustomField Custom field endpoint
 * @property string|null $Description Description of the entry. Can be different for the sales entry lines
 * @property int|null $Division Division code
 * @property string|null $Document Document that is manually linked to the invoice
 * @property int|null $DocumentNumber Number of the document
 * @property string|null $DocumentSubject Subject of the document
 * @property CarbonImmutable|null $DueDate The due date for payments. This date is calculated based on the EntryDate and the Paymentcondition
 * @property CarbonImmutable|null $EntryDate Invoice date
 * @property int|null $EntryNumber Entry number, for sales invoices this is the invoice number
 * @property string|null $ExternalLinkDescription Description of ExternalLink
 * @property string|null $ExternalLinkReference Reference of ExternalLink
 * @property float|null $GAccountAmountFC A positive value of the amount indicates that the amount is to be paid by the customer to your G bank account.In case of a credit invoice th...
 * @property int|null $InvoiceNumber Assigned at entry or at printing depending on setting. The number assigned is based on the freenumbers as defined for the Journal. When prin...
 * @property string|null $InvoiceStatusInformation Detailed information on the status of the sales invoice in case of collaboration with 3rd parties like Peppol
 * @property bool|null $IsExtraDuty Indicates whether the invoice has extra duty
 * @property string|null $Journal The journal code. Every invoice should be linked to a sales journal
 * @property string|null $JournalDescription Description of Journal
 * @property CarbonImmutable|null $Modified Last modified date
 * @property string|null $Modifier User ID of modifier
 * @property string|null $ModifierFullName Name of modifier
 * @property int|null $OrderNumber Number to indentify the invoice. Order numbers are not unique. Default the number is based on a setting for the first free number
 * @property string|null $PaymentCondition The payment condition used for due date and discount calculation
 * @property string|null $PaymentConditionDescription Description of PaymentCondition
 * @property string|null $PaymentConditionPaymentMethod Payment method of Payment condition. Values: B = On credit, I = Collection, K = Cash
 * @property string|null $PaymentReference The payment reference used for bank imports, VAT return and Tax reference
 * @property int|null $ProcessNumber Internal processing number, only relevant for Germany
 * @property float|null $Rate Foreign currency rate
 * @property int|null $ReportingPeriod The period of the transaction lines. The period should exist in the period date table
 * @property int|null $ReportingYear The financial year to which the entry belongs. The financial year should exist in the period date table
 * @property bool|null $Reversal Indicates if amounts are reversed
 * @property list<SalesEntryLine>|null $SalesEntryLines Collection of lines
 * @property int|null $Status Status: 20 = Open, 50 = Processed
 * @property string|null $StatusDescription Description of Status
 * @property int|null $Type Type: 20 = Sales entry, 21 = Sales credit note
 * @property string|null $TypeDescription Description of Type
 * @property float|null $VATAmountDC Vat amount in the default currency of the company
 * @property float|null $VATAmountFC Vat amount in the currency of the transaction
 * @property float|null $WithholdingTaxAmountDC Withholding tax amount, Spanish legislation only
 * @property float|null $WithholdingTaxBaseAmount Withholding tax base amount to calculate withholding amount, Spanish legislation only
 * @property float|null $WithholdingTaxPercentage Withholding tax percentage, Spanish legislation only
 * @property string|null $YourRef Reference of the customer, like order number
 */
class SalesEntry extends Entity
{
    public const string PATH = 'salesentry/SalesEntries';

    public const array METHODS = ['GET', 'POST', 'PUT', 'DELETE'];

    public const array KEY = ['EntryID'];

    public const ?string SCOPE = 'financial-accounting';

    public const bool WEBHOOK = true;

    public const array TYPES = [
        'EntryID' => 'guid',
        'AmountDC' => 'float',
        'AmountFC' => 'float',
        'BatchNumber' => 'int',
        'Created' => 'datetime',
        'Creator' => 'guid',
        'CreatorFullName' => 'string',
        'Currency' => 'string',
        'Customer' => 'guid',
        'CustomerName' => 'string',
        'CustomField' => 'string',
        'Description' => 'string',
        'Division' => 'int',
        'Document' => 'guid',
        'DocumentNumber' => 'int',
        'DocumentSubject' => 'string',
        'DueDate' => 'datetime',
        'EntryDate' => 'datetime',
        'EntryNumber' => 'int',
        'ExternalLinkDescription' => 'string',
        'ExternalLinkReference' => 'string',
        'GAccountAmountFC' => 'float',
        'InvoiceNumber' => 'int',
        'InvoiceStatusInformation' => 'string',
        'IsExtraDuty' => 'bool',
        'Journal' => 'string',
        'JournalDescription' => 'string',
        'Modified' => 'datetime',
        'Modifier' => 'guid',
        'ModifierFullName' => 'string',
        'OrderNumber' => 'int',
        'PaymentCondition' => 'string',
        'PaymentConditionDescription' => 'string',
        'PaymentConditionPaymentMethod' => 'string',
        'PaymentReference' => 'string',
        'ProcessNumber' => 'int',
        'Rate' => 'float',
        'ReportingPeriod' => 'int',
        'ReportingYear' => 'int',
        'Reversal' => 'bool',
        'Status' => 'int',
        'StatusDescription' => 'string',
        'Type' => 'int',
        'TypeDescription' => 'string',
        'VATAmountDC' => 'float',
        'VATAmountFC' => 'float',
        'WithholdingTaxAmountDC' => 'float',
        'WithholdingTaxBaseAmount' => 'float',
        'WithholdingTaxPercentage' => 'float',
        'YourRef' => 'string',
    ];

    public const array RELATIONS = [
        'SalesEntryLines' => SalesEntryLine::class,
    ];

    public const array REQUIRED = [
        'Customer',
        'Journal',
        'SalesEntryLines',
    ];

    public const array READ_ONLY = [
        'AmountDC',
        'AmountFC',
        'Created',
        'Creator',
        'CreatorFullName',
        'CustomerName',
        'CustomField',
        'Division',
        'DocumentNumber',
        'DocumentSubject',
        'ExternalLinkDescription',
        'JournalDescription',
        'Modified',
        'Modifier',
        'ModifierFullName',
        'PaymentConditionDescription',
        'PaymentConditionPaymentMethod',
        'Status',
        'StatusDescription',
        'Type',
        'TypeDescription',
        'VATAmountDC',
    ];

    public const array CREATE_ONLY = [
        'EntryID',
        'SalesEntryLines',
    ];
}
