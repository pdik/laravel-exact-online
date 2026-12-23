<?php

declare(strict_types=1);

namespace Pdik\ExactOnline\Entities\PurchaseEntry;

use Carbon\CarbonImmutable;
use Pdik\ExactOnline\Entities\Entity;

/**
 * /api/v1/{division}/purchaseentry/PurchaseEntries (GET, POST, PUT, DELETE)
 *
 * @see https://start.exactonline.nl/docs/HlpRestAPIResourcesDetails.aspx?name=PurchaseEntryPurchaseEntries
 *
 * @property string|null $EntryID Primary key
 * @property float|null $AmountDC Amount in the default currency of the company
 * @property float|null $AmountFC Amount in the currency of the transaction
 * @property int|null $BatchNumber The number of the batch of entries. Normally a batch consists of multiple entries. Batchnumbers are filled for invoices created by: - Fixed...
 * @property CarbonImmutable|null $Created Creation date
 * @property string|null $Creator User ID of creator
 * @property string|null $CreatorFullName Name of creator
 * @property string|null $Currency Currency code
 * @property string|null $CustomField Custom field endpoint
 * @property string|null $Description Description
 * @property int|null $Division Division code
 * @property string|null $Document Reference to document
 * @property int|null $DocumentNumber Document number
 * @property string|null $DocumentSubject Document subject
 * @property CarbonImmutable|null $DueDate Date when payment should be done
 * @property CarbonImmutable|null $EntryDate Invoice date
 * @property int|null $EntryNumber Entry number
 * @property string|null $ExternalLinkDescription Description of ExternalLink
 * @property string|null $ExternalLinkReference External link
 * @property float|null $GAccountAmountFC A positive value of the amount indicates that the amount is to be paid to the suppliers G bank account.In case of a credit invoice the amoun...
 * @property int|null $InvoiceNumber Invoice number
 * @property string|null $Journal Journal
 * @property string|null $JournalDescription Description of Journal
 * @property CarbonImmutable|null $Modified Last modified date
 * @property string|null $Modifier User ID of modifier
 * @property string|null $ModifierFullName Name of modifier
 * @property int|null $OrderNumber Order number
 * @property string|null $PaymentCondition Payment condition
 * @property string|null $PaymentConditionDescription Description of PaymentCondition
 * @property string|null $PaymentConditionPaymentMethod Payment method of Payment condition. Values: B = On credit, I = Collection, K = Cash
 * @property string|null $PaymentReference The payment reference used for bank imports, VAT return and Tax reference
 * @property int|null $ProcessNumber Internal processing number, only relevant for Germany
 * @property list<PurchaseEntryLine>|null $PurchaseEntryLines Collection of lines
 * @property float|null $Rate Currency exchange rate
 * @property int|null $ReportingPeriod The period of the transaction lines. The period should exist in the period date table
 * @property int|null $ReportingYear The financial year to which the entry belongs. The financial year should exist in the period date table
 * @property bool|null $Reversal Indicates that amounts are reversed
 * @property int|null $Status Status: 5 = Rejected, 20 = Open, 50 = Processed
 * @property string|null $StatusDescription Description of Status
 * @property string|null $Supplier Reference to supplier (account)
 * @property string|null $SupplierName Name of supplier
 * @property int|null $Type Type: 30 = Purchase entry, 31 = Purchase credit note
 * @property string|null $TypeDescription Description of Type
 * @property float|null $VATAmountDC Vat Amount in the default currency of the company
 * @property float|null $VATAmountFC Vat Amount in the currency of the transaction
 * @property string|null $YourRef Your reference
 */
class PurchaseEntry extends Entity
{
    public const string PATH = 'purchaseentry/PurchaseEntries';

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
        'Supplier' => 'guid',
        'SupplierName' => 'string',
        'Type' => 'int',
        'TypeDescription' => 'string',
        'VATAmountDC' => 'float',
        'VATAmountFC' => 'float',
        'YourRef' => 'string',
    ];

    public const array RELATIONS = [
        'PurchaseEntryLines' => PurchaseEntryLine::class,
    ];

    public const array REQUIRED = [
        'Journal',
        'PurchaseEntryLines',
        'Supplier',
    ];

    public const array READ_ONLY = [
        'AmountDC',
        'AmountFC',
        'Created',
        'Creator',
        'CreatorFullName',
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
        'SupplierName',
        'Type',
        'TypeDescription',
        'VATAmountDC',
    ];

    public const array CREATE_ONLY = [
        'EntryID',
        'PurchaseEntryLines',
    ];
}
