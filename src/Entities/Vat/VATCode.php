<?php

declare(strict_types=1);

namespace Pdik\ExactOnline\Entities\Vat;

use Carbon\CarbonImmutable;
use Pdik\ExactOnline\Entities\Entity;

/**
 * /api/v1/{division}/vat/VATCodes (GET, POST, PUT, DELETE)
 *
 * @see https://start.exactonline.nl/docs/HlpRestAPIResourcesDetails.aspx?name=VATVATCodes
 *
 * @property string|null $ID Primary key
 * @property string|null $Account Tax account
 * @property string|null $AccountCode Code of Account
 * @property string|null $AccountName Name of Account
 * @property int|null $CalculationBasis Indicates how to calculate the tax. 0 = based on the gross amount, 1 = based on the gross amount + another tax
 * @property bool|null $Charged Indicates if transactions using the VAT code are transactions of the domestic VAT charging regulation (such as those for subcontractors) or...
 * @property string|null $Code VAT code
 * @property string|null $Country Obsolete
 * @property CarbonImmutable|null $Created Creation date
 * @property string|null $Creator User ID of creator
 * @property string|null $CreatorFullName Name of creator
 * @property string|null $CustomField Custom field endpoint
 * @property string|null $Description Description of the VAT code
 * @property int|null $Division Division code
 * @property string|null $EUSalesListing Used in all legislations except France. Indicates if and how transactions using the VAT code appear on the ICT return (EU sales list). L = L...
 * @property int|null $ExcludeVATListing ExcludeVATListing. Used in Belgium Legislation to indicate whether the entries need to be excluded from the VAT Listing.
 * @property string|null $GLDiscountPurchase Indicates the purchase discount GL account linked to the VAT codes for German legislation
 * @property string|null $GLDiscountPurchaseCode Code of the G/L account used for VAT corrections of settlement discount purchase (Germany only)
 * @property string|null $GLDiscountPurchaseDescription Description of the G/L account used for VAT corrections of settlement discount purchase (Germany only)
 * @property string|null $GLDiscountSales Indicates the sales discount GL account linked to the VAT codes for German legislation
 * @property string|null $GLDiscountSalesCode Code of the G/L account used for VAT corrections of settlement discount sales (Germany only)
 * @property string|null $GLDiscountSalesDescription Description of the G/L account used for VAT corrections of settlement discount sales (Germany only)
 * @property string|null $GLToClaim G/L account that is used to book the VAT to claim. If you enter purchases with a VAT code, the VAT amount to be claimed is entered to this V...
 * @property string|null $GLToClaimCode Code of the VAT to claim G/L account for the VAT code
 * @property string|null $GLToClaimDescription Description of the VAT to claim G/L account for the VAT code
 * @property string|null $GLToPay G/L account that is used to book the VAT to pay. If you enter sales with a VAT code, the VAT amount to be paid is entered to this VAT accoun...
 * @property string|null $GLToPayCode Code of the VAT to pay G/L account for the VAT code
 * @property string|null $GLToPayDescription Description of the VAT to pay G/L account for the VAT code
 * @property bool|null $IntraStat Used in all legislations except France. Indicates if intrastat is used
 * @property string|null $IntrastatType Used in France legislation only. Indicates if and how transactions using the VAT code appear on the DEB/DES return. L = Goods, N = Empty, S...
 * @property bool|null $IsBlocked Indicates if the VAT code may still be used
 * @property string|null $LegalText Legal description for VAT code to print in the total block of the invoice
 * @property CarbonImmutable|null $Modified Last modified date
 * @property string|null $Modifier User ID of modifier
 * @property string|null $ModifierFullName User name of modifier
 * @property string|null $OssCountry OSS country. Available when OneStopShop featureset is enabled in the administration.
 * @property float|null $Percentage Active Percentage of the VAT code
 * @property int|null $TaxReturnType Indicates what type of Taxcode it is: can be VAT, IncomeTax
 * @property string|null $Type Indicates how the VAT amount should be calculated in relation to the invoice amount. B = VAT 0% (Only base amount), E = Excluding, I = Inclu...
 * @property string|null $VatDocType Field in VAT code maintenance to calculate different VATs depending on the selected document type. P = purchase invoice, F = freelance invoi...
 * @property int|null $VatMargin The VAT margin scheme is used for the trade of secondhand goods which are purchased without VAT (for example when a company buys a secondhan...
 * @property int|null $VATPartialRatio Partial ratio explains which part of the VAT the company has to pay. Used in some branches where the sellers have a bad reputation, so the b...
 * @property list<VatPercentage>|null $VATPercentages VAT percentages. You can have several VAT percentages, with start and end dates
 * @property string|null $VATTransactionType Indicates the type of transactions for which the VAT code may be used. B = Both, P = Purchase, S = Sales
 */
class VATCode extends Entity
{
    public const string PATH = 'vat/VATCodes';

    public const array METHODS = ['GET', 'POST', 'PUT', 'DELETE'];

    public const ?string SCOPE = 'financial-accounting';

    public const array TYPES = [
        'ID' => 'guid',
        'Account' => 'guid',
        'AccountCode' => 'string',
        'AccountName' => 'string',
        'CalculationBasis' => 'int',
        'Charged' => 'bool',
        'Code' => 'string',
        'Country' => 'string',
        'Created' => 'datetime',
        'Creator' => 'guid',
        'CreatorFullName' => 'string',
        'CustomField' => 'string',
        'Description' => 'string',
        'Division' => 'int',
        'EUSalesListing' => 'string',
        'ExcludeVATListing' => 'int',
        'GLDiscountPurchase' => 'guid',
        'GLDiscountPurchaseCode' => 'string',
        'GLDiscountPurchaseDescription' => 'string',
        'GLDiscountSales' => 'guid',
        'GLDiscountSalesCode' => 'string',
        'GLDiscountSalesDescription' => 'string',
        'GLToClaim' => 'guid',
        'GLToClaimCode' => 'string',
        'GLToClaimDescription' => 'string',
        'GLToPay' => 'guid',
        'GLToPayCode' => 'string',
        'GLToPayDescription' => 'string',
        'IntraStat' => 'bool',
        'IntrastatType' => 'string',
        'IsBlocked' => 'bool',
        'LegalText' => 'string',
        'Modified' => 'datetime',
        'Modifier' => 'guid',
        'ModifierFullName' => 'string',
        'OssCountry' => 'string',
        'Percentage' => 'float',
        'TaxReturnType' => 'int',
        'Type' => 'string',
        'VatDocType' => 'string',
        'VatMargin' => 'int',
        'VATPartialRatio' => 'int',
        'VATTransactionType' => 'string',
    ];

    public const array RELATIONS = [
        'VATPercentages' => VatPercentage::class,
    ];

    public const array REQUIRED = [
        'Code',
        'Description',
    ];

    public const array READ_ONLY = [
        'AccountCode',
        'AccountName',
        'Country',
        'Created',
        'Creator',
        'CreatorFullName',
        'CustomField',
        'Division',
        'GLDiscountPurchaseCode',
        'GLDiscountPurchaseDescription',
        'GLDiscountSalesCode',
        'GLDiscountSalesDescription',
        'GLToClaimCode',
        'GLToClaimDescription',
        'GLToPayCode',
        'GLToPayDescription',
        'Modified',
        'Modifier',
        'ModifierFullName',
        'Percentage',
    ];

    public const array CREATE_ONLY = [
        'ID',
        'VATPercentages',
    ];
}
