<?php

declare(strict_types=1);

namespace Pdik\ExactOnline\Entities\PurchaseEntry;

use Carbon\CarbonImmutable;
use Pdik\ExactOnline\Entities\Entity;

/**
 * /api/v1/{division}/purchaseentry/PurchaseEntryLines (GET, POST, PUT, DELETE)
 *
 * @see https://start.exactonline.nl/docs/HlpRestAPIResourcesDetails.aspx?name=PurchaseEntryPurchaseEntryLines
 *
 * @property string|null $ID Primary key
 * @property float|null $AmountDC Amount in the default currency of the company
 * @property float|null $AmountFC Amount in the currency of the transaction
 * @property string|null $Asset Reference to asset
 * @property string|null $AssetDescription Asset description
 * @property string|null $CostCenter Reference to cost center
 * @property string|null $CostCenterDescription Description of CostCenter
 * @property string|null $CostUnit Reference to cost unit
 * @property string|null $CostUnitDescription Description of CostUnit
 * @property string|null $CustomField Custom field endpoint
 * @property string|null $Description Description
 * @property int|null $Division Division code
 * @property string|null $EntryID Reference to header of the purchase entry
 * @property string|null $Expense Expense related to the Work Breakdown Structure of the selected project. Only available with a professional service license
 * @property string|null $ExpenseDescription Description of expense. Only available with a professional service license
 * @property CarbonImmutable|null $From From date to identify the range for accrued/deferred costs. This is used in combination with the property 'To' that defines the end date
 * @property string|null $GLAccount General ledger account
 * @property string|null $GLAccountCode Code of GLAccount
 * @property string|null $GLAccountDescription Description of GLAccount
 * @property string|null $IntraStatArea IntraStat area (only relevant when IntraStat for purchase is enabled in the administration)
 * @property string|null $IntraStatCountry IntraStatCountry (only relevant when IntraStat for purchase is enabled in the administration)
 * @property string|null $IntraStatDeliveryTerm IntraStat delivery term (only relevant when IntraStat for purchase is enabled in the administration)
 * @property string|null $IntraStatTransactionA IntraStat transaction A (only relevant when IntraStat for purchase is enabled in the administration)
 * @property string|null $IntraStatTransactionB IntraStat transaction B (only relevant when IntraStat for purchase is enabled in the Belgium, Luxembourg, France & United Kingdom administra...
 * @property string|null $IntraStatTransportMethod IntraStat transport method (only relevant when IntraStat for purchase is enabled in the administration)
 * @property int|null $LineNumber Line number
 * @property string|null $Notes Extra remarks
 * @property float|null $PrivateUsePercentage Percentage of re-invoice part of a cost to the owner of the company.
 * @property string|null $Project Reference to project
 * @property string|null $ProjectDescription Description of Project
 * @property string|null $ProjectRebillItem Item used to rebill this purchase entry line. Only available with a professional service license
 * @property float|null $Quantity Quantity
 * @property string|null $SerialNumber Serial number
 * @property float|null $StatisticalNetWeight Statistical NetWeight (only relevant when IntraStat for purchase is enabled in the administration)
 * @property string|null $StatisticalNumber Statistical Number (only relevant when IntraStat for purchase is enabled in the administration)
 * @property float|null $StatisticalQuantity Statistical Quantity (only relevant when IntraStat for purchase is enabled in the administration)
 * @property float|null $StatisticalValue Statistical Value (only relevant when IntraStat for purchase is enabled in the administration)
 * @property string|null $Subscription Reference to subscription
 * @property string|null $SubscriptionDescription Description of Subscription
 * @property CarbonImmutable|null $To To date to identify the range for accrued/deferred costs. This is used in combination with the property 'From' that defines the start date
 * @property string|null $TrackingNumber Reference to tracking number
 * @property string|null $TrackingNumberDescription Description of TrackingNumber
 * @property int|null $Type Type: 30 = Purchase entry, 31 = Purchase credit note
 * @property float|null $VATAmountDC VAT amount in the default currency of the company
 * @property float|null $VATAmountFC VAT amount in the currency of the transaction. Use this property to specify a VAT amount that differs from the VAT amount that is automatica...
 * @property float|null $VATBaseAmountDC VAT base amount in the default currency of the company
 * @property float|null $VATBaseAmountFC VAT base amount in the currency of the transaction
 * @property string|null $VATCode VAT code. If this property is not filled, it will use the default VAT code of the G/L account property
 * @property string|null $VATCodeDescription Description of VATCode
 * @property float|null $VATNonDeductiblePercentage If not the full amount of the VAT is deductible, you can indicate a percentage for the non deductible part. This is used during the entry of...
 * @property float|null $VATPercentage VAT percentage
 * @property float|null $WithholdingAmountDC Withholding tax amount for spanish legislation
 * @property string|null $WithholdingTax Withholding tax key for spanish legislation
 */
class PurchaseEntryLine extends Entity
{
    public const string PATH = 'purchaseentry/PurchaseEntryLines';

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
        'Expense' => 'guid',
        'ExpenseDescription' => 'string',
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
        'PrivateUsePercentage' => 'float',
        'Project' => 'guid',
        'ProjectDescription' => 'string',
        'ProjectRebillItem' => 'guid',
        'Quantity' => 'float',
        'SerialNumber' => 'string',
        'StatisticalNetWeight' => 'float',
        'StatisticalNumber' => 'string',
        'StatisticalQuantity' => 'float',
        'StatisticalValue' => 'float',
        'Subscription' => 'guid',
        'SubscriptionDescription' => 'string',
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
        'VATNonDeductiblePercentage' => 'float',
        'VATPercentage' => 'float',
        'WithholdingAmountDC' => 'float',
        'WithholdingTax' => 'string',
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
        'ExpenseDescription',
        'GLAccountCode',
        'GLAccountDescription',
        'LineNumber',
        'ProjectDescription',
        'SubscriptionDescription',
        'TrackingNumberDescription',
        'Type',
        'VATAmountDC',
        'VATBaseAmountDC',
        'VATCodeDescription',
    ];

    public const array CREATE_ONLY = [
        'ID',
    ];
}
