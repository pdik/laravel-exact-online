<?php

declare(strict_types=1);

namespace Pdik\ExactOnline\Entities\Financial;

use Carbon\CarbonImmutable;
use Pdik\ExactOnline\Entities\Entity;

/**
 * /api/v1/{division}/financial/GLAccounts (GET, POST, PUT, DELETE)
 *
 * @see https://start.exactonline.nl/docs/HlpRestAPIResourcesDetails.aspx?name=FinancialGLAccounts
 *
 * @property string|null $ID Primary Key
 * @property int|null $AllowCostsInSales Allow cost base amount and vat amount to be generated in sales entries
 * @property int|null $AssimilatedVATBox AssimilatedVATBox (France)
 * @property string|null $BalanceSide The following values are supported: D (Debit) C (Credit)
 * @property string|null $BalanceType The following values are supported: B (Balance Sheet) W (Profit & Loss)
 * @property int|null $BelcotaxType Indentify the kind of rewarding for the G/L account. This is used in the official document for the fiscal fiches Belcotax
 * @property string|null $Code Unique Code of the G/L account
 * @property bool|null $Compress Indicate if this G/L account should be shown as compressed without the details in the CRW report of G/L history
 * @property string|null $Costcenter Cost Center linked to the G/L account
 * @property string|null $CostcenterDescription Description of Costcenter
 * @property string|null $Costunit Cost Unit linked to the G/L account
 * @property string|null $CostunitDescription Description of Costunit
 * @property CarbonImmutable|null $Created Creation date
 * @property string|null $Creator User ID of creator
 * @property string|null $CreatorFullName Name of creator
 * @property string|null $CustomField Custom field endpoint
 * @property list<DeductibilityPercentage>|null $DeductibilityPercentages Deductibility percentages. You can have several Deductibility percentages, with start and end dates
 * @property string|null $Description Name of the G/L account. If Multilanguage featureset is enabled in the administration and the G/L account already has a set of termed descri...
 * @property int|null $Division Division code
 * @property int|null $ExcludeVATListing General ledger transactions on this G/L account should not appear on the VAT listing
 * @property float|null $ExpenseNonDeductiblePercentage Expenses on this G/L account can not be used to reduce the incomes
 * @property bool|null $IsBlocked When blocked you can't use this general ledger account anymore for new entries
 * @property bool|null $Matching Allow entries on this general ledger account to be matched via the G/L account card
 * @property CarbonImmutable|null $Modified Last modified date
 * @property string|null $Modifier User ID of modifier
 * @property string|null $ModifierFullName Name of modifier
 * @property string|null $PrivateGLAccount If a private use percentage is defined, you need to specify the G/L account used for the re-invoice of the private use to the owner of the c...
 * @property float|null $PrivatePercentage Specify the percentage of the cost that should be re-invoiced to the owner of the company as private use of the costs
 * @property string|null $ReportingCode Used in the export of yearly report
 * @property bool|null $RevalueCurrency Indicates if the amounts booked on this general ledger account will be recalculated when currency revaluation is done
 * @property string|null $SearchCode Search Code
 * @property int|null $Type The type of the G/L account. Supported values are: 10 = Cash 12 = Bank 14 = Credit card 16 = Payment services 20 = Accounts receivable 21 =...
 * @property string|null $TypeDescription Description of Type
 * @property int|null $UseCostcenter Indicates if cost centers can be used when using this general ledger account. The following values are supported: 0 (Optional) 1 (Mandatory)...
 * @property int|null $UseCostunit Indicates if cost units can be used when using this general ledger account. The following values are supported: 0 (Optional) 1 (Mandatory) 2...
 * @property string|null $VATCode VAT Code linked to the G/L account
 * @property string|null $VATDescription Description of VAT
 * @property string|null $VATGLAccountType Specify the kind of purchase this G/L account is used for. This is important for the Belgian VAT return to indicate in which VAT box the bas...
 * @property string|null $VATNonDeductibleGLAccount If you use a percentage of non deductible VAT, you can specify another G/L account that will be used for the non deductible part of the VAT...
 * @property float|null $VATNonDeductiblePercentage If not the full amount of the VAT is deductible, you can indicate a percentage for the non decuctible part. This is used during the entry of...
 * @property string|null $VATSystem The following values are supported: I (Invoice) C (Cash) (France)
 * @property string|null $YearEndCostGLAccount Indicates the costing account for year end calculations
 * @property string|null $YearEndReflectionGLAccount Indicates the reflection account that is used by year end application
 */
class GLAccount extends Entity
{
    public const string PATH = 'financial/GLAccounts';

    public const array METHODS = ['GET', 'POST', 'PUT', 'DELETE'];

    public const ?string SCOPE = 'financial-generalledgers';

    public const bool WEBHOOK = true;

    public const array TYPES = [
        'ID' => 'guid',
        'AllowCostsInSales' => 'int',
        'AssimilatedVATBox' => 'int',
        'BalanceSide' => 'string',
        'BalanceType' => 'string',
        'BelcotaxType' => 'int',
        'Code' => 'string',
        'Compress' => 'bool',
        'Costcenter' => 'string',
        'CostcenterDescription' => 'string',
        'Costunit' => 'string',
        'CostunitDescription' => 'string',
        'Created' => 'datetime',
        'Creator' => 'guid',
        'CreatorFullName' => 'string',
        'CustomField' => 'string',
        'Description' => 'string',
        'Division' => 'int',
        'ExcludeVATListing' => 'int',
        'ExpenseNonDeductiblePercentage' => 'float',
        'IsBlocked' => 'bool',
        'Matching' => 'bool',
        'Modified' => 'datetime',
        'Modifier' => 'guid',
        'ModifierFullName' => 'string',
        'PrivateGLAccount' => 'guid',
        'PrivatePercentage' => 'float',
        'ReportingCode' => 'string',
        'RevalueCurrency' => 'bool',
        'SearchCode' => 'string',
        'Type' => 'int',
        'TypeDescription' => 'string',
        'UseCostcenter' => 'int',
        'UseCostunit' => 'int',
        'VATCode' => 'string',
        'VATDescription' => 'string',
        'VATGLAccountType' => 'string',
        'VATNonDeductibleGLAccount' => 'guid',
        'VATNonDeductiblePercentage' => 'float',
        'VATSystem' => 'string',
        'YearEndCostGLAccount' => 'guid',
        'YearEndReflectionGLAccount' => 'guid',
    ];

    public const array RELATIONS = [
        'DeductibilityPercentages' => DeductibilityPercentage::class,
    ];

    public const array REQUIRED = [
        'Code',
        'Description',
    ];

    public const array READ_ONLY = [
        'CostcenterDescription',
        'CostunitDescription',
        'Created',
        'Creator',
        'CreatorFullName',
        'CustomField',
        'Division',
        'Modified',
        'Modifier',
        'ModifierFullName',
        'TypeDescription',
        'VATDescription',
    ];

    public const array CREATE_ONLY = [
        'ID',
        'DeductibilityPercentages',
    ];
}
