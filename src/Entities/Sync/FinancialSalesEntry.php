<?php

declare(strict_types=1);

namespace Pdik\ExactOnline\Entities\Sync;

use Carbon\CarbonImmutable;
use Pdik\ExactOnline\Entities\Entity;

/**
 * /api/v1/{division}/sync/Financial/SalesEntries (GET)
 *
 * @see https://start.exactonline.nl/docs/HlpRestAPIResourcesDetails.aspx?name=SyncFinancialSalesEntries
 *
 * @property int|null $Timestamp Timestamp
 * @property string|null $AccountCode Code of the Account
 * @property float|null $AmountDC Amount in the default currency of the company. For the header lines (LineNumber = 0) of an entry this is the SUM(AmountDC) of all lines
 * @property float|null $AmountFC Amount in the currency of the transaction. For the header this is the sum of all lines, including VAT
 * @property float|null $AmountVATBaseFC Vat base amount in the currency of the transaction
 * @property float|null $AmountVATFC Vat amount in the currency of the transaction
 * @property string|null $Asset Reference to asset
 * @property string|null $AssetCode Code of Asset
 * @property string|null $AssetDescription Description of Asset
 * @property int|null $BatchNumber The number of the batch of entries. Normally a batch consists of multiple entries. Batchnumbers are filled for invoices created by: - Fixed...
 * @property string|null $CostCenter Reference to cost center
 * @property string|null $CostCenterDescription Description of CostCenter
 * @property string|null $CostUnit Reference to cost unit
 * @property string|null $CostUnitDescription Description of CostUnit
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
 * @property string|null $EntryID The unique ID of the entry. Via this ID all transaction lines of a single entry can be retrieved
 * @property int|null $EntryNumber Entry number, for sales invoices this is the invoice number
 * @property float|null $ExchangeRate Exchange rate
 * @property string|null $ExternalLinkDescription Description of ExternalLink
 * @property string|null $ExternalLinkReference Reference of ExternalLink
 * @property float|null $ExtraDutyAmountFC Extra duty amount
 * @property float|null $ExtraDutyPercentage Extra duty percentage
 * @property int|null $FinancialPeriod Financial period
 * @property int|null $FinancialYear Financial year
 * @property float|null $GAccountAmountFC A positive value of the amount indicates that the amount is to be paid by the customer to your G bank account.In case of a credit invoice th...
 * @property string|null $GLAccount General ledger account
 * @property string|null $GLAccountCode Code of GLAccount
 * @property string|null $GLAccountDescription Description of GLAccount
 * @property string|null $ID Primary key
 * @property int|null $InvoiceNumber Assigned at entry or at printing depending on setting. The number assigned is based on the freenumbers as defined for the Journal. When prin...
 * @property string|null $InvoiceStatusInformation Detailed information on the status of the sales invoice in case of collaboration with 3rd parties like Peppol
 * @property bool|null $IsExtraDuty Indicates whether the invoice has extra duty
 * @property string|null $Item Reference to item
 * @property string|null $ItemCode Code of Item
 * @property string|null $ItemDescription Description of Item
 * @property string|null $Journal The journal code. Every invoice should be linked to a sales journal
 * @property string|null $JournalDescription Description of Journal
 * @property int|null $LineNumber Indicates the sequence of the lines within one entry
 * @property int|null $LineType Line type
 * @property CarbonImmutable|null $Modified Last modified date
 * @property string|null $Modifier User ID of modifier
 * @property string|null $ModifierFullName Name of modifier
 * @property string|null $Notes Extra remarks
 * @property string|null $OffsetID OffsetID
 * @property int|null $OrderNumber Number to indentify the invoice. Order numbers are not unique. Default the number is based on a setting for the first free number
 * @property string|null $PaymentCondition The payment condition used for due date and discount calculation
 * @property string|null $PaymentConditionDescription Description of PaymentCondition
 * @property string|null $PaymentConditionPaymentMethod Payment method of Payment condition. Values: B = On credit, I = Collection, K = Cash
 * @property float|null $PaymentDiscountAmount Discount amount when paid in time
 * @property string|null $PaymentReference The payment reference used for bank imports, VAT return and Tax reference
 * @property int|null $ProcessNumber Internal processing number, only relevant for Germany
 * @property string|null $Project Reference to project
 * @property string|null $ProjectCode Code of Project
 * @property string|null $ProjectDescription Description of Project
 * @property string|null $ProjectWBS Reference to Project WBS
 * @property string|null $ProjectWBSDescription Description of Project WBS
 * @property float|null $Quantity Quantity
 * @property float|null $Rate Foreign currency rate
 * @property int|null $ReportingPeriod The period of the transaction lines. The period should exist in the period date table
 * @property int|null $ReportingYear The financial year to which the entry belongs. The financial year should exist in the period date table
 * @property bool|null $Reversal Indicates if amounts are reversed
 * @property string|null $SerialNumber Obsolete
 * @property int|null $Status Status: 20 = Open, 50 = Processed
 * @property string|null $StatusDescription Description of Status
 * @property string|null $Subscription Reference to subscription line (Note: LineNumber greater than 0 is subscription line)
 * @property string|null $SubscriptionDescription Description of subscription line
 * @property string|null $TrackingNumber Tracking number of item
 * @property string|null $TrackingNumberDescription Tracking number description
 * @property int|null $Type Type: 20 = Sales entry, 21 = Sales credit note
 * @property string|null $TypeDescription Description of Type
 * @property float|null $VATAmountDC Vat amount in the default currency of the company
 * @property float|null $VATAmountFC Vat amount in the currency of the transaction
 * @property string|null $VATCode Vat code
 * @property string|null $VATCodeDescription Description of VATCode
 * @property float|null $VATPercentage Vat percentage
 * @property string|null $VATType Vat type
 * @property float|null $WithholdingTaxAmountDC Withholding tax amount, Spanish legislation only
 * @property float|null $WithholdingTaxBaseAmount Withholding tax base amount to calculate withholding amount, Spanish legislation only
 * @property float|null $WithholdingTaxPercentage Withholding tax percentage, Spanish legislation only
 * @property string|null $YourRef Reference of the customer, like order number
 */
class FinancialSalesEntry extends Entity
{
    public const string PATH = 'sync/Financial/SalesEntries';

    public const array METHODS = ['GET'];

    public const array KEY = ['Timestamp'];

    public const ?string SCOPE = 'financial-accounting';

    public const array TYPES = [
        'Timestamp' => 'int64',
        'AccountCode' => 'string',
        'AmountDC' => 'float',
        'AmountFC' => 'float',
        'AmountVATBaseFC' => 'float',
        'AmountVATFC' => 'float',
        'Asset' => 'guid',
        'AssetCode' => 'string',
        'AssetDescription' => 'string',
        'BatchNumber' => 'int',
        'CostCenter' => 'string',
        'CostCenterDescription' => 'string',
        'CostUnit' => 'string',
        'CostUnitDescription' => 'string',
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
        'EntryID' => 'guid',
        'EntryNumber' => 'int',
        'ExchangeRate' => 'float',
        'ExternalLinkDescription' => 'string',
        'ExternalLinkReference' => 'string',
        'ExtraDutyAmountFC' => 'float',
        'ExtraDutyPercentage' => 'float',
        'FinancialPeriod' => 'int',
        'FinancialYear' => 'int',
        'GAccountAmountFC' => 'float',
        'GLAccount' => 'guid',
        'GLAccountCode' => 'string',
        'GLAccountDescription' => 'string',
        'ID' => 'guid',
        'InvoiceNumber' => 'int',
        'InvoiceStatusInformation' => 'string',
        'IsExtraDuty' => 'bool',
        'Item' => 'guid',
        'ItemCode' => 'string',
        'ItemDescription' => 'string',
        'Journal' => 'string',
        'JournalDescription' => 'string',
        'LineNumber' => 'int',
        'LineType' => 'int',
        'Modified' => 'datetime',
        'Modifier' => 'guid',
        'ModifierFullName' => 'string',
        'Notes' => 'string',
        'OffsetID' => 'guid',
        'OrderNumber' => 'int',
        'PaymentCondition' => 'string',
        'PaymentConditionDescription' => 'string',
        'PaymentConditionPaymentMethod' => 'string',
        'PaymentDiscountAmount' => 'float',
        'PaymentReference' => 'string',
        'ProcessNumber' => 'int',
        'Project' => 'guid',
        'ProjectCode' => 'string',
        'ProjectDescription' => 'string',
        'ProjectWBS' => 'guid',
        'ProjectWBSDescription' => 'string',
        'Quantity' => 'float',
        'Rate' => 'float',
        'ReportingPeriod' => 'int',
        'ReportingYear' => 'int',
        'Reversal' => 'bool',
        'SerialNumber' => 'string',
        'Status' => 'int',
        'StatusDescription' => 'string',
        'Subscription' => 'guid',
        'SubscriptionDescription' => 'string',
        'TrackingNumber' => 'string',
        'TrackingNumberDescription' => 'string',
        'Type' => 'int',
        'TypeDescription' => 'string',
        'VATAmountDC' => 'float',
        'VATAmountFC' => 'float',
        'VATCode' => 'string',
        'VATCodeDescription' => 'string',
        'VATPercentage' => 'float',
        'VATType' => 'string',
        'WithholdingTaxAmountDC' => 'float',
        'WithholdingTaxBaseAmount' => 'float',
        'WithholdingTaxPercentage' => 'float',
        'YourRef' => 'string',
    ];
}
