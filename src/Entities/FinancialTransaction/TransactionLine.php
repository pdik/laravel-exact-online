<?php

declare(strict_types=1);

namespace Pdik\ExactOnline\Entities\FinancialTransaction;

use Carbon\CarbonImmutable;
use Pdik\ExactOnline\Entities\Entity;

/**
 * /api/v1/{division}/financialtransaction/TransactionLines (GET)
 *
 * @see https://start.exactonline.nl/docs/HlpRestAPIResourcesDetails.aspx?name=FinancialTransactionTransactionLines
 *
 * @property string|null $ID Primary key
 * @property string|null $Account Reference to account
 * @property string|null $AccountCode Code of the Account
 * @property string|null $AccountName Name of the Account
 * @property float|null $AmountDC Amount in the default currency of the company
 * @property float|null $AmountFC Amount in the currency of the transaction
 * @property float|null $AmountVATBaseFC Vat base amount in the currency of the transaction
 * @property float|null $AmountVATFC Vat amount in the currency of the transaction
 * @property string|null $Asset Reference to asset
 * @property string|null $AssetCode Code of Asset
 * @property string|null $AssetDescription Description of Asset
 * @property string|null $CostCenter Reference to cost center
 * @property string|null $CostCenterDescription Description of CostCenter
 * @property string|null $CostUnit Reference to cost unit
 * @property string|null $CostUnitDescription Description of CostUnit
 * @property CarbonImmutable|null $Created Creation date
 * @property string|null $Creator User ID of creator
 * @property string|null $CreatorFullName Name of creator
 * @property string|null $Currency Currency
 * @property string|null $CustomField Custom field endpoint
 * @property CarbonImmutable|null $Date Entry date
 * @property string|null $Description Description
 * @property int|null $Division Division code
 * @property string|null $Document Reference to document
 * @property int|null $DocumentNumber Number of the document
 * @property string|null $DocumentSubject Subject of the document
 * @property CarbonImmutable|null $DueDate Date that payment should be done
 * @property string|null $EntryID The transaction lines that make up a financial entry share the same EntryID
 * @property int|null $EntryNumber Entry number of the header
 * @property float|null $ExchangeRate Exchange rate
 * @property string|null $ExternalLinkDescription Description of ExternalLink
 * @property string|null $ExternalLinkReference External link
 * @property float|null $ExtraDutyAmountFC Extra duty amount
 * @property float|null $ExtraDutyPercentage Extra duty percentage
 * @property int|null $FinancialPeriod Financial period
 * @property int|null $FinancialYear Financial year
 * @property string|null $GLAccount General ledger account
 * @property string|null $GLAccountCode Code of GLAccount
 * @property string|null $GLAccountDescription Description of GLAccount
 * @property int|null $InvoiceNumber Invoice number
 * @property string|null $Item Reference to item
 * @property string|null $ItemCode Code of Item
 * @property string|null $ItemDescription Description of Item
 * @property string|null $JournalCode The journal code
 * @property string|null $JournalDescription The journal description
 * @property int|null $LineNumber Line number
 * @property int|null $LineType Line type
 * @property CarbonImmutable|null $Modified Last modified date
 * @property string|null $Modifier User ID of modifier
 * @property string|null $ModifierFullName Name of modifier
 * @property string|null $Notes Extra remarks
 * @property string|null $OffsetID OffsetID
 * @property int|null $OrderNumber Order number
 * @property string|null $PaymentConditionCode The payment condition used for due date and discount calculation
 * @property float|null $PaymentDiscountAmount Discount amount when paid in time
 * @property float|null $PaymentDiscountAmountFC Discount amount when paid in time in the currency of the transaction
 * @property string|null $PaymentReference Payment reference
 * @property string|null $Project Reference to project
 * @property string|null $ProjectCode Code of Project
 * @property string|null $ProjectDescription Description of Project
 * @property float|null $Quantity Quantity
 * @property string|null $SerialNumber Obsolete
 * @property string|null $ShopOrder Reference to shop order
 * @property int|null $Status 20 = Open, 50 = Processed
 * @property string|null $Subscription Reference to subscription line (Note: LineNumber greater than 0 is subscription line)
 * @property string|null $SubscriptionDescription Description of subscription line
 * @property string|null $TrackingNumber Tracking number of item
 * @property string|null $TrackingNumberDescription Tracking number description
 * @property int|null $Type 142 = Issue to parent
 * @property string|null $VATCode Vat code
 * @property string|null $VATCodeDescription Description of VATCode
 * @property float|null $VATPercentage Vat percentage
 * @property string|null $VATType Vat type
 * @property string|null $YourRef Your reference (of customer)
 */
class TransactionLine extends Entity
{
    public const string PATH = 'financialtransaction/TransactionLines';

    public const array METHODS = ['GET'];

    public const ?string SCOPE = 'financial-accounting';

    public const bool WEBHOOK = true;

    public const array TYPES = [
        'ID' => 'guid',
        'Account' => 'guid',
        'AccountCode' => 'string',
        'AccountName' => 'string',
        'AmountDC' => 'float',
        'AmountFC' => 'float',
        'AmountVATBaseFC' => 'float',
        'AmountVATFC' => 'float',
        'Asset' => 'guid',
        'AssetCode' => 'string',
        'AssetDescription' => 'string',
        'CostCenter' => 'string',
        'CostCenterDescription' => 'string',
        'CostUnit' => 'string',
        'CostUnitDescription' => 'string',
        'Created' => 'datetime',
        'Creator' => 'guid',
        'CreatorFullName' => 'string',
        'Currency' => 'string',
        'CustomField' => 'string',
        'Date' => 'datetime',
        'Description' => 'string',
        'Division' => 'int',
        'Document' => 'guid',
        'DocumentNumber' => 'int',
        'DocumentSubject' => 'string',
        'DueDate' => 'datetime',
        'EntryID' => 'guid',
        'EntryNumber' => 'int',
        'ExchangeRate' => 'float',
        'ExternalLinkDescription' => 'string',
        'ExternalLinkReference' => 'string',
        'ExtraDutyAmountFC' => 'float',
        'ExtraDutyPercentage' => 'float',
        'FinancialPeriod' => 'int',
        'FinancialYear' => 'int',
        'GLAccount' => 'guid',
        'GLAccountCode' => 'string',
        'GLAccountDescription' => 'string',
        'InvoiceNumber' => 'int',
        'Item' => 'guid',
        'ItemCode' => 'string',
        'ItemDescription' => 'string',
        'JournalCode' => 'string',
        'JournalDescription' => 'string',
        'LineNumber' => 'int',
        'LineType' => 'int',
        'Modified' => 'datetime',
        'Modifier' => 'guid',
        'ModifierFullName' => 'string',
        'Notes' => 'string',
        'OffsetID' => 'guid',
        'OrderNumber' => 'int',
        'PaymentConditionCode' => 'string',
        'PaymentDiscountAmount' => 'float',
        'PaymentDiscountAmountFC' => 'float',
        'PaymentReference' => 'string',
        'Project' => 'guid',
        'ProjectCode' => 'string',
        'ProjectDescription' => 'string',
        'Quantity' => 'float',
        'SerialNumber' => 'string',
        'ShopOrder' => 'guid',
        'Status' => 'int',
        'Subscription' => 'guid',
        'SubscriptionDescription' => 'string',
        'TrackingNumber' => 'string',
        'TrackingNumberDescription' => 'string',
        'Type' => 'int',
        'VATCode' => 'string',
        'VATCodeDescription' => 'string',
        'VATPercentage' => 'float',
        'VATType' => 'string',
        'YourRef' => 'string',
    ];

    public const ?array FILTERABLE = [
        'ID',
        'Account',
        'AccountCode',
        'Asset',
        'CostCenter',
        'CostUnit',
        'Date',
        'Description',
        'Document',
        'EntryID',
        'EntryNumber',
        'FinancialPeriod',
        'FinancialYear',
        'GLAccount',
        'GLAccountCode',
        'InvoiceNumber',
        'Item',
        'JournalCode',
        'Modified',
        'OffsetID',
        'OrderNumber',
        'Project',
        'ProjectCode',
        'ShopOrder',
        'Status',
        'Subscription',
        'Type',
        'VATCode',
        'VATType',
        'YourRef',
    ];
}
