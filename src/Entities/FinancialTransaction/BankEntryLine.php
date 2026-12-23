<?php

declare(strict_types=1);

namespace Pdik\ExactOnline\Entities\FinancialTransaction;

use Carbon\CarbonImmutable;
use Pdik\ExactOnline\Entities\Entity;

/**
 * /api/v1/{division}/financialtransaction/BankEntryLines (GET, POST)
 *
 * @see https://start.exactonline.nl/docs/HlpRestAPIResourcesDetails.aspx?name=FinancialTransactionBankEntryLines
 *
 * @property string|null $ID Primary key
 * @property string|null $Account Reference to Account
 * @property string|null $AccountCode Code of Account
 * @property string|null $AccountName Name of Account
 * @property float|null $AmountDC Amount in the default currency of the company
 * @property float|null $AmountFC Amount in the currency of the transaction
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
 * @property string|null $CustomField Custom field endpoint
 * @property CarbonImmutable|null $Date Date of the statement line
 * @property string|null $Description Description
 * @property int|null $Division Division code
 * @property string|null $Document Reference to a document
 * @property int|null $DocumentNumber Number of Document
 * @property string|null $DocumentSubject Subject of Document
 * @property string|null $EntryID Reference to the header
 * @property int|null $EntryNumber Entry number of the header
 * @property float|null $ExchangeRate Exchange rate
 * @property string|null $GLAccount General ledger account
 * @property string|null $GLAccountCode Code of GLAccount
 * @property string|null $GLAccountDescription Description of GLAccount
 * @property int|null $LineNumber Line number
 * @property CarbonImmutable|null $Modified Last modified date
 * @property string|null $Modifier User ID of modifier
 * @property string|null $ModifierFullName Name of modifier
 * @property string|null $Notes Extra remarks
 * @property string|null $OffsetID Reference to offset line
 * @property int|null $OurRef Invoice number
 * @property string|null $Project Reference to a project
 * @property string|null $ProjectCode Code of Project
 * @property string|null $ProjectDescription Description of Project
 * @property float|null $Quantity Quantity
 * @property string|null $VATCode Reference to vat code. If this property is not filled, it will use the default VAT code of the G/L account property
 * @property string|null $VATCodeDescription Description of VATCode
 * @property float|null $VATPercentage Vat code percentage
 * @property string|null $VATType Type of vat code
 */
class BankEntryLine extends Entity
{
    public const string PATH = 'financialtransaction/BankEntryLines';

    public const array METHODS = ['GET', 'POST'];

    public const ?string SCOPE = 'financial-accounting';

    public const bool WEBHOOK = true;

    public const array TYPES = [
        'ID' => 'guid',
        'Account' => 'guid',
        'AccountCode' => 'string',
        'AccountName' => 'string',
        'AmountDC' => 'float',
        'AmountFC' => 'float',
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
        'CustomField' => 'string',
        'Date' => 'datetime',
        'Description' => 'string',
        'Division' => 'int',
        'Document' => 'guid',
        'DocumentNumber' => 'int',
        'DocumentSubject' => 'string',
        'EntryID' => 'guid',
        'EntryNumber' => 'int',
        'ExchangeRate' => 'float',
        'GLAccount' => 'guid',
        'GLAccountCode' => 'string',
        'GLAccountDescription' => 'string',
        'LineNumber' => 'int',
        'Modified' => 'datetime',
        'Modifier' => 'guid',
        'ModifierFullName' => 'string',
        'Notes' => 'string',
        'OffsetID' => 'guid',
        'OurRef' => 'int',
        'Project' => 'guid',
        'ProjectCode' => 'string',
        'ProjectDescription' => 'string',
        'Quantity' => 'float',
        'VATCode' => 'string',
        'VATCodeDescription' => 'string',
        'VATPercentage' => 'float',
        'VATType' => 'string',
    ];

    public const array REQUIRED = [
        'AmountFC',
        'EntryID',
        'GLAccount',
    ];

    public const array READ_ONLY = [
        'ID',
        'AccountCode',
        'AccountName',
        'AmountDC',
        'AssetCode',
        'AssetDescription',
        'CostCenterDescription',
        'CostUnitDescription',
        'Created',
        'Creator',
        'CreatorFullName',
        'CustomField',
        'Division',
        'DocumentNumber',
        'DocumentSubject',
        'EntryNumber',
        'GLAccountCode',
        'GLAccountDescription',
        'LineNumber',
        'Modified',
        'Modifier',
        'ModifierFullName',
        'OffsetID',
        'ProjectCode',
        'ProjectDescription',
        'VATCodeDescription',
    ];
}
