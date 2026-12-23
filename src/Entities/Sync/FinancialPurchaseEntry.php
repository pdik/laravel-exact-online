<?php

declare(strict_types=1);

namespace Pdik\ExactOnline\Entities\Sync;

use Carbon\CarbonImmutable;
use Pdik\ExactOnline\Entities\Entity;

/**
 * /api/v1/{division}/sync/Financial/PurchaseEntries (GET)
 *
 * @see https://start.exactonline.nl/docs/HlpRestAPIResourcesDetails.aspx?name=SyncFinancialPurchaseEntries
 *
 * @property int|null $Timestamp Timestamp
 * @property string|null $AccountCode Code of the Account
 * @property float|null $AmountDC Amount in the default currency of the company
 * @property float|null $AmountFC Amount in the currency of the transaction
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
 * @property string|null $Currency Currency code
 * @property string|null $CustomField Custom field endpoint
 * @property string|null $Description Description
 * @property int|null $Division Division code
 * @property string|null $Document Reference to document
 * @property int|null $DocumentNumber Document number
 * @property string|null $DocumentSubject Document subject
 * @property CarbonImmutable|null $DueDate Date when payment should be done
 * @property CarbonImmutable|null $EntryDate Invoice date
 * @property string|null $EntryID The transaction lines that make up a financial entry share the same EntryID
 * @property int|null $EntryNumber Entry number
 * @property float|null $ExchangeRate Exchange rate
 * @property string|null $ExternalLinkDescription Description of ExternalLink
 * @property string|null $ExternalLinkReference External link
 * @property float|null $ExtraDutyAmountFC Extra duty amount
 * @property float|null $ExtraDutyPercentage Extra duty percentage
 * @property int|null $FinancialPeriod Financial period
 * @property int|null $FinancialYear Financial year
 * @property float|null $GAccountAmountFC A positive value of the amount indicates that the amount is to be paid to the suppliers G bank account.In case of a credit invoice the amoun...
 * @property string|null $GLAccount General ledger account
 * @property string|null $GLAccountCode Code of GLAccount
 * @property string|null $GLAccountDescription Description of GLAccount
 * @property string|null $ID Primary key
 * @property int|null $InvoiceNumber Invoice number
 * @property string|null $Item Reference to item
 * @property string|null $ItemCode Code of Item
 * @property string|null $ItemDescription Description of Item
 * @property string|null $Journal Journal
 * @property string|null $JournalDescription Description of Journal
 * @property int|null $LineNumber Indicates the sequence of the lines within one entry
 * @property int|null $LineType Line type
 * @property CarbonImmutable|null $Modified Last modified date
 * @property string|null $Modifier User ID of modifier
 * @property string|null $ModifierFullName Name of modifier
 * @property string|null $Notes Extra remarks
 * @property string|null $OffsetID OffsetID
 * @property int|null $OrderNumber Order number
 * @property string|null $PaymentCondition Payment condition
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
 * @property float|null $Rate Currency exchange rate
 * @property int|null $ReportingPeriod The period of the transaction lines. The period should exist in the period date table
 * @property int|null $ReportingYear The financial year to which the entry belongs. The financial year should exist in the period date table
 * @property bool|null $Reversal Indicates that amounts are reversed
 * @property string|null $SerialNumber Obsolete
 * @property int|null $Status Status: 5 = Rejected, 20 = Open, 50 = Processed
 * @property string|null $StatusDescription Description of Status
 * @property string|null $Subscription Reference to subscription line (Note: LineNumber greater than 0 is subscription line)
 * @property string|null $SubscriptionDescription Description of subscription line
 * @property string|null $Supplier Reference to supplier (account)
 * @property string|null $SupplierName Name of supplier
 * @property string|null $TrackingNumber Tracking number of item
 * @property string|null $TrackingNumberDescription Tracking number description
 * @property int|null $Type Type: 30 = Purchase entry, 31 = Purchase credit note
 * @property string|null $TypeDescription Description of Type
 * @property float|null $VATAmountDC Vat Amount in the default currency of the company
 * @property float|null $VATAmountFC Vat Amount in the currency of the transaction
 * @property string|null $VATCode Vat code
 * @property string|null $VATCodeDescription Description of VATCode
 * @property float|null $VATPercentage Vat percentage
 * @property string|null $VATType Vat type
 * @property string|null $YourRef Your reference
 */
class FinancialPurchaseEntry extends Entity
{
    public const string PATH = 'sync/Financial/PurchaseEntries';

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
        'Supplier' => 'guid',
        'SupplierName' => 'string',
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
        'YourRef' => 'string',
    ];
}
