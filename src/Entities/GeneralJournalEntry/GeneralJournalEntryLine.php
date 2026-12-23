<?php

declare(strict_types=1);

namespace Pdik\ExactOnline\Entities\GeneralJournalEntry;

use Carbon\CarbonImmutable;
use Pdik\ExactOnline\Entities\Entity;

/**
 * /api/v1/{division}/generaljournalentry/GeneralJournalEntryLines (GET, POST)
 *
 * @see https://start.exactonline.nl/docs/HlpRestAPIResourcesDetails.aspx?name=GeneralJournalEntryGeneralJournalEntryLines
 *
 * @property string|null $ID Primary key
 * @property string|null $Account Reference to account
 * @property string|null $AccountCode Code of Account
 * @property string|null $AccountName Name of Account
 * @property float|null $AmountDC Amount in the default currency of the company, If an 'Including' VAT code is used this amount includes the VAT amount.
 * @property float|null $AmountFC Amount in the currency of the transaction. If an 'Including' VAT code is used this amount includes the VAT amount.
 * @property float|null $AmountVATDC Vat amount in the default currency of the company.
 * @property float|null $AmountVATFC Vat amount in the currency of the transaction. If you want to set this in a POST you have to specify VATCode as well.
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
 * @property string|null $CustomField Custom field endpoint
 * @property CarbonImmutable|null $Date Entry date
 * @property string|null $Description Description
 * @property int|null $Division Division code
 * @property string|null $Document Reference to document
 * @property int|null $DocumentNumber Document number
 * @property string|null $DocumentSubject Document subject
 * @property string|null $EntryID Reference to header of the entry
 * @property int|null $EntryNumber Entry number of the header
 * @property string|null $GLAccount General ledger account
 * @property string|null $GLAccountCode Code of GLAccount
 * @property string|null $GLAccountDescription Description of GLAccount
 * @property int|null $LineNumber Line number
 * @property CarbonImmutable|null $Modified Last modified date
 * @property string|null $Modifier User ID of modifier
 * @property string|null $ModifierFullName Name of modifier
 * @property string|null $Notes Extra remarks
 * @property string|null $OffsetID OffsetID - The GUID of the entryline which contain the off set amount of this entry
 * @property int|null $OurRef Our ref of general journal entry
 * @property string|null $Project Reference to project
 * @property string|null $ProjectCode Code of Project
 * @property string|null $ProjectDescription Description of Project
 * @property float|null $Quantity Quantity
 * @property float|null $VATBaseAmountDC VAT base amount in the default currency of the company
 * @property float|null $VATBaseAmountFC VAT base amount in the currency of the transaction
 * @property string|null $VATCode VATCode can only be used if the general journal has VAT enabled. VAT Lines will be automatically created if the VATCode is specified when cr...
 * @property string|null $VATCodeDescription Description of VATCode
 * @property float|null $VATPercentage Vat percentage
 * @property string|null $VATType The VAT type determines what the values are in relation to VAT returns. The following values are supported: A Sales VAT to pay, D Credit not...
 */
class GeneralJournalEntryLine extends Entity
{
    public const string PATH = 'generaljournalentry/GeneralJournalEntryLines';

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
        'AmountVATDC' => 'float',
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
        'VATBaseAmountDC' => 'float',
        'VATBaseAmountFC' => 'float',
        'VATCode' => 'string',
        'VATCodeDescription' => 'string',
        'VATPercentage' => 'float',
        'VATType' => 'string',
    ];

    public const array REQUIRED = [
        'EntryID',
        'GLAccount',
    ];

    public const array READ_ONLY = [
        'AccountCode',
        'AccountName',
        'AmountDC',
        'AmountVATDC',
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
        'ProjectCode',
        'ProjectDescription',
        'VATBaseAmountDC',
        'VATBaseAmountFC',
        'VATCodeDescription',
        'VATType',
    ];
}
