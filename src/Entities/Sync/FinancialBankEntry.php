<?php

declare(strict_types=1);

namespace Pdik\ExactOnline\Entities\Sync;

use Carbon\CarbonImmutable;
use Pdik\ExactOnline\Entities\Entity;

/**
 * /api/v1/{division}/sync/Financial/BankEntries (GET)
 *
 * @see https://start.exactonline.nl/docs/HlpRestAPIResourcesDetails.aspx?name=SyncFinancialBankEntries
 *
 * @property int|null $Timestamp Timestamp
 * @property string|null $Account Reference to Account
 * @property string|null $AccountCode Code of Account
 * @property string|null $AccountName Name of Account
 * @property float|null $AmountDC Amount in the default currency of the company
 * @property float|null $AmountFC Amount in the currency of the transaction
 * @property float|null $AmountVATBaseFC Vat base amount in the currency of the transaction
 * @property float|null $AmountVATFC Vat amount in the currency of the transaction
 * @property string|null $Asset Reference to an asset
 * @property string|null $AssetCode Code of Asset
 * @property string|null $AssetDescription Description of Asset
 * @property string|null $CostCenter Reference to a cost center
 * @property string|null $CostCenterDescription Description of CostCenter
 * @property string|null $CostUnit Reference to a cost unit
 * @property string|null $CostUnitDescription Description of CostUnit
 * @property CarbonImmutable|null $Created Creation date
 * @property string|null $Creator User ID of creator
 * @property string|null $CreatorFullName Name of creator
 * @property string|null $Currency Currency
 * @property string|null $CustomField Custom field endpoint
 * @property CarbonImmutable|null $Date Date of the statement line
 * @property string|null $Description Description
 * @property int|null $Division Division code
 * @property string|null $Document Reference to a document
 * @property int|null $DocumentNumber Number of Document
 * @property string|null $DocumentSubject Subject of Document
 * @property CarbonImmutable|null $DueDate Date that payment should be done
 * @property string|null $EntryID Reference to the header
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
 * @property string|null $ID Primary key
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
 * @property string|null $OffsetID Reference to offset line
 * @property int|null $OrderNumber Order number
 * @property int|null $OurRef Invoice number
 * @property float|null $PaymentDiscountAmount Discount amount when paid in time
 * @property string|null $PaymentReference Payment reference
 * @property string|null $Project Reference to a project
 * @property string|null $ProjectCode Code of Project
 * @property string|null $ProjectDescription Description of Project
 * @property float|null $Quantity Quantity
 * @property string|null $SerialNumber Obsolete
 * @property int|null $Status 20 = Open, 50 = Processed
 * @property string|null $Subscription Reference to subscription line (Note: LineNumber greater than 0 is subscription line)
 * @property string|null $SubscriptionDescription Description of subscription line
 * @property string|null $TrackingNumber Tracking number of item
 * @property string|null $TrackingNumberDescription Tracking number description
 * @property int|null $Type 142 = Issue to parent
 * @property string|null $VATCode Reference to vat code. If this property is not filled, it will use the default VAT code of the G/L account property
 * @property string|null $VATCodeDescription Description of VATCode
 * @property float|null $VATPercentage Vat code percentage
 * @property string|null $VATType Type of vat code
 * @property string|null $YourRef Your reference (of customer)
 */
class FinancialBankEntry extends Entity
{
    public const string PATH = 'sync/Financial/BankEntries';

    public const array METHODS = ['GET'];

    public const array KEY = ['Timestamp'];

    public const ?string SCOPE = 'financial-accounting';

    public const array TYPES = [
        'Timestamp' => 'int64',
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
        'ID' => 'guid',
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
        'OurRef' => 'int',
        'PaymentDiscountAmount' => 'float',
        'PaymentReference' => 'string',
        'Project' => 'guid',
        'ProjectCode' => 'string',
        'ProjectDescription' => 'string',
        'Quantity' => 'float',
        'SerialNumber' => 'string',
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
}
