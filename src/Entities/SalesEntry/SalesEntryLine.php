<?php

declare(strict_types=1);

namespace Pdik\ExactOnline\Entities\SalesEntry;

use Carbon\CarbonImmutable;
use Pdik\ExactOnline\Entities\Entity;

/**
 * /api/v1/{division}/salesentry/SalesEntryLines (GET, POST, PUT, DELETE)
 *
 * @see https://start.exactonline.nl/docs/HlpRestAPIResourcesDetails.aspx?name=SalesEntrySalesEntryLines
 *
 * @property string|null $ID Primary key
 * @property float|null $AmountDC Amount in the default currency of the company. For almost all lines this can be calculated like: AmountDC = AmountFC * RateFC.
 * @property float|null $AmountFC For normal lines it's the amount excluding VAT
 * @property string|null $Asset Reference to Asset
 * @property string|null $AssetDescription Description of Asset
 * @property string|null $CostCenter Reference to Cost center
 * @property string|null $CostCenterDescription Description of CostCenter
 * @property string|null $CostUnit Reference to Cost unit
 * @property string|null $CostUnitDescription Description of CostUnit
 * @property string|null $CustomField Custom field endpoint
 * @property string|null $Description Description. Can be different for header and lines
 * @property int|null $Division Division code
 * @property string|null $EntryID The unique ID of the entry. Via this ID all transaction lines of a single entry can be retrieved
 * @property float|null $ExtraDutyAmountFC Extra duty amount in the currency of the transaction. Both extra duty amount and VAT amount need to be specified in order to differ this pro...
 * @property float|null $ExtraDutyPercentage Extra duty percentage for the item
 * @property CarbonImmutable|null $From From date to identify the range for accrued/deferred revenue. This is used in combination with the property 'To' that defines the end date
 * @property string|null $GLAccount The GL Account of the invoice line. This field is generated based on the revenue account of the item (or the related item group). G/L Accoun...
 * @property string|null $GLAccountCode Code of GLAccount
 * @property string|null $GLAccountDescription Description of GLAccount
 * @property string|null $IntraStatArea IntraStat area (only relevant when IntraStat for sales is enabled in the administration)
 * @property string|null $IntraStatCountry IntraStatCountry (only relevant when IntraStat for sales is enabled in the administration)
 * @property string|null $IntraStatDeliveryTerm IntraStat delivery term (only relevant when IntraStat for sales is enabled in the administration)
 * @property string|null $IntraStatTransactionA IntraStat transaction A (only relevant when IntraStat for sales is enabled in the administration)
 * @property string|null $IntraStatTransactionB IntraStat transaction B (only relevant when IntraStat for sales is enabled in the Belgium, Luxembourg, France & United Kingdom administratio...
 * @property string|null $IntraStatTransportMethod IntraStat transport method (only relevant when IntraStat for sales is enabled in the administration)
 * @property int|null $LineNumber Indicates the sequence of the lines within one entry
 * @property string|null $Notes Extra notes
 * @property string|null $Project The project to which the sales transaction line is linked. The project can be different per line. Sometimes also the project in the header i...
 * @property string|null $ProjectDescription Description of Project
 * @property float|null $Quantity The number of items sold in default units. The quantity shown in the entry screen is Quantity * UnitFactor
 * @property string|null $SerialNumber Serial number
 * @property float|null $StatisticalNetWeight Statistical NetWeight (only relevant when IntraStat for sales is enabled in the administration)
 * @property string|null $StatisticalNumber Statistical Number (only relevant when IntraStat for sales is enabled in the administration)
 * @property float|null $StatisticalQuantity Statistical Quantity (only relevant when IntraStat for sales is enabled in the administration)
 * @property float|null $StatisticalValue Statistical Value (only relevant when IntraStat for sales is enabled in the administration)
 * @property string|null $Subscription When generating invoices from subscriptions, this field records the link between invoice lines and subscription lines
 * @property string|null $SubscriptionDescription Description of Subscription
 * @property string|null $TaxSchedule Obsolete
 * @property CarbonImmutable|null $To To date to identify the range for accrued/deferred revenue. This is used in combination with the property 'From' that defines the start date
 * @property string|null $TrackingNumber Reference to TrackingNumber
 * @property string|null $TrackingNumberDescription Description of TrackingNumber
 * @property int|null $Type Type: 20 = Sales entry, 21 = Sales credit note
 * @property float|null $VATAmountDC VAT amount in the default currency of the company
 * @property float|null $VATAmountFC VAT amount in the currency of the transaction. Use this property to specify a VAT amount that differs from the VAT amount that is automatica...
 * @property float|null $VATBaseAmountDC The VAT base amount in the default currency of the company. This is calculated based on the VATBaseAmountFC
 * @property float|null $VATBaseAmountFC The VAT base amount in invoice currency. This is calculated with the use of VAT codes. It's an internal value
 * @property string|null $VATCode The VAT code used when the invoice was registered. If this property is not filled, it will use the default VAT code of the G/L account prope...
 * @property string|null $VATCodeDescription Description of VATCode
 * @property float|null $VATPercentage The VAT percentage of the VAT code. This is the percentage at the moment the invoice is created. It's also used by the default calculation o...
 */
class SalesEntryLine extends Entity
{
    public const string PATH = 'salesentry/SalesEntryLines';

    public const array METHODS = ['GET', 'POST', 'PUT', 'DELETE'];

    public const ?string SCOPE = 'financial-accounting';

    public const bool WEBHOOK = true;

    public const array TYPES = [
        'ID' => 'guid',
        'AmountDC' => 'float',
        'AmountFC' => 'float',
        'Asset' => 'guid',
        'AssetDescription' => 'string',
        'CostCenter' => 'string',
        'CostCenterDescription' => 'string',
        'CostUnit' => 'string',
        'CostUnitDescription' => 'string',
        'CustomField' => 'string',
        'Description' => 'string',
        'Division' => 'int',
        'EntryID' => 'guid',
        'ExtraDutyAmountFC' => 'float',
        'ExtraDutyPercentage' => 'float',
        'From' => 'datetime',
        'GLAccount' => 'guid',
        'GLAccountCode' => 'string',
        'GLAccountDescription' => 'string',
        'IntraStatArea' => 'string',
        'IntraStatCountry' => 'string',
        'IntraStatDeliveryTerm' => 'string',
        'IntraStatTransactionA' => 'string',
        'IntraStatTransactionB' => 'string',
        'IntraStatTransportMethod' => 'string',
        'LineNumber' => 'int',
        'Notes' => 'string',
        'Project' => 'guid',
        'ProjectDescription' => 'string',
        'Quantity' => 'float',
        'SerialNumber' => 'string',
        'StatisticalNetWeight' => 'float',
        'StatisticalNumber' => 'string',
        'StatisticalQuantity' => 'float',
        'StatisticalValue' => 'float',
        'Subscription' => 'guid',
        'SubscriptionDescription' => 'string',
        'TaxSchedule' => 'guid',
        'To' => 'datetime',
        'TrackingNumber' => 'guid',
        'TrackingNumberDescription' => 'string',
        'Type' => 'int',
        'VATAmountDC' => 'float',
        'VATAmountFC' => 'float',
        'VATBaseAmountDC' => 'float',
        'VATBaseAmountFC' => 'float',
        'VATCode' => 'string',
        'VATCodeDescription' => 'string',
        'VATPercentage' => 'float',
    ];

    public const array REQUIRED = [
        'AmountFC',
        'EntryID',
        'GLAccount',
    ];

    public const array READ_ONLY = [
        'AmountDC',
        'AssetDescription',
        'CostCenterDescription',
        'CostUnitDescription',
        'CustomField',
        'Division',
        'GLAccountCode',
        'GLAccountDescription',
        'LineNumber',
        'ProjectDescription',
        'SubscriptionDescription',
        'TrackingNumberDescription',
        'Type',
        'VATAmountDC',
        'VATCodeDescription',
    ];

    public const array CREATE_ONLY = [
        'ID',
    ];
}
