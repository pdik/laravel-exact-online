<?php

declare(strict_types=1);

namespace Pdik\ExactOnline\Entities\Crm;

use Carbon\CarbonImmutable;
use Pdik\ExactOnline\Entities\Entity;

/**
 * /api/v1/{division}/crm/Accounts (GET, POST, PUT, DELETE)
 *
 * @see https://start.exactonline.nl/docs/HlpRestAPIResourcesDetails.aspx?name=CRMAccounts
 *
 * @property string|null $ID Primary key
 * @property string|null $Accountant Reference to the accountant of the customer. Conditions: The referred accountant must have value > 0 in the field IsAccountant
 * @property string|null $AccountManager ID of the account manager
 * @property string|null $AccountManagerFullName Name of the account manager
 * @property int|null $AccountManagerHID Number of the account manager
 * @property string|null $ActivitySector Reference to Activity sector of the account
 * @property string|null $ActivitySubSector Reference to Activity sub-sector of the account
 * @property string|null $AddressLine1 Visit address first line
 * @property string|null $AddressLine2 Visit address second line
 * @property string|null $AddressLine3 Visit address third line
 * @property int|null $AutomaticProcessProposedEntry Automatically create entries for complete entry proposals
 * @property list<BankAccount>|null $BankAccounts Collection of Bank accounts
 * @property bool|null $Blocked Indicates if the account is blocked
 * @property string|null $BRIN Obsolete
 * @property string|null $BSN Citizen Service Number for the Netherlands
 * @property string|null $BusinessType Reference to the business type of the account
 * @property bool|null $CanDropShip Indicates the default for the possibility to drop ship when an item is linked to a supplier
 * @property string|null $ChamberOfCommerce Chamber of commerce number
 * @property string|null $City Visit address City
 * @property string|null $Classification Obsolete
 * @property string|null $Classification1 Account classification 1
 * @property string|null $Classification2 Account classification 2
 * @property string|null $Classification3 Account classification 3
 * @property string|null $Classification4 Account classification 4
 * @property string|null $Classification5 Account classification 5
 * @property string|null $Classification6 Account classification 6
 * @property string|null $Classification7 Account classification 7
 * @property string|null $Classification8 Account classification 8
 * @property string|null $ClassificationDescription Obsolete
 * @property string|null $ClientGroup ID of the client group
 * @property string|null $ClientGroupDescription Description of the client group
 * @property string|null $Code Unique key, fixed length numeric string with leading spaces, length 18. IMPORTANT: When you use OData $filter on this field you have to make...
 * @property string|null $CodeAtSupplier Code under which your own company is known at the account
 * @property string|null $CompanySize Reference to Company size of the account
 * @property int|null $ConsolidationScenario Consolidation scenario (Time & Billing). Values: 0 = No consolidation, 1 = Item, 2 = Item + Project, 3 = Item + Employee, 4 = Item + Employe...
 * @property CarbonImmutable|null $ControlledDate Date of the latest control of account data with external web service
 * @property string|null $Costcenter Obsolete
 * @property string|null $CostcenterDescription Obsolete
 * @property int|null $CostPaid Obsolete
 * @property string|null $Country Country code
 * @property string|null $CountryName Country name
 * @property CarbonImmutable|null $Created Creation date
 * @property string|null $Creator User ID of creator
 * @property string|null $CreatorFullName Name of creator
 * @property float|null $CreditLinePurchase Maximum amount of credit for Purchase. If no value has been defined, there is no credit limit
 * @property float|null $CreditLineSales Maximum amount of credit for sales. If no value has been defined, there is no credit limit
 * @property string|null $Currency Obsolete
 * @property CarbonImmutable|null $CustomerSince Obsolete
 * @property string|null $CustomField Custom field endpoint. Provided only for the Exact Online Premium users.
 * @property string|null $DatevCreditorCode DATEV creditor code for Germany legislation
 * @property string|null $DatevDebtorCode DATEV debtor code for Germany legislation
 * @property int|null $DeliveryAdvice Indicates how deliveries are handled. Values: 0 = Partial, orders can be delivered partial, 1 = Complete the order needs to be complete to d...
 * @property float|null $DiscountPurchase Default discount percentage for purchase. This is stored as a fraction. ie 5.5% is stored as .055
 * @property float|null $DiscountSales Default discount percentage for sales. This is stored as a fraction. ie 5.5% is stored as .055
 * @property int|null $Division Division code
 * @property string|null $Document Obsolete
 * @property string|null $DunsNumber Obsolete
 * @property string|null $Email E-Mail address of the account
 * @property bool|null $EnableSalesPaymentLink Indicates whether payment link is activated for sales
 * @property CarbonImmutable|null $EndDate Determines in combination with the start date if the account is active. If the current date is > end date the account is inactive
 * @property string|null $EORINumber EORI number
 * @property CarbonImmutable|null $EstablishedDate RegistrationDate
 * @property string|null $Fax Fax number
 * @property string|null $GLAccountPurchase Default (corporate) GL offset account for purchase (cost)
 * @property string|null $GLAccountSales Default (corporate) GL offset account for sales (revenue)
 * @property string|null $GLAP Default GL account for Accounts Payable
 * @property string|null $GLAR Default GL account for Accounts Receivable
 * @property string|null $GlnNumber Global Location Number can be used by companies to identify their locations, giving them complete flexibility to identify any type or level...
 * @property bool|null $HasWithholdingTaxSales Indicates whether a customer has withholding tax on sales
 * @property bool|null $IgnoreDatevWarningMessage Suppressed warning message when there is duplication on the DATEV code
 * @property string|null $IncotermAddressPurchase Address of Incoterm for Purchase
 * @property string|null $IncotermAddressSales Address of Incoterm for Sales
 * @property string|null $IncotermCodePurchase Code of Incoterm for Purchase
 * @property string|null $IncotermCodeSales Code of Incoterm for Sales
 * @property int|null $IncotermVersionPurchase Version of Incoterm for Purchase Supported version for Incoterms : 2010, 2020
 * @property int|null $IncotermVersionSales Version of Incoterm for Sales Supported version for Incoterms : 2010, 2020
 * @property string|null $IntraStatArea Intrastat Area
 * @property string|null $IntraStatDeliveryTerm Intrastat delivery method
 * @property string|null $IntraStatSystem System for Intrastat
 * @property string|null $IntraStatTransactionA Transaction type A for Intrastat
 * @property string|null $IntraStatTransactionB Transaction type B for Intrastat
 * @property string|null $IntraStatTransportMethod Transport method for Intrastat
 * @property string|null $InvoiceAccount ID of account to be invoiced instead of this account
 * @property string|null $InvoiceAccountCode Code of InvoiceAccount
 * @property string|null $InvoiceAccountName Name of InvoiceAccount
 * @property int|null $InvoiceAttachmentType Indicates which attachment types should be sent when a sales invoice is printed. Only values in related table with Invoice=1 are allowed
 * @property int|null $InvoicingMethod Method of sending for sales invoices. Values: 1: Paper, 2: EMail, 4: Mailbox (electronic exchange), 8: Send and track, 32: Send via Peppol T...
 * @property int|null $IsAccountant Indicates whether the account is an accountant. Values: 0 = No accountant, 1 = True, but accountant doesn't want his name to be published in...
 * @property int|null $IsAgency Indicates whether the accounti is an agency
 * @property int|null $IsAnonymised Indicates whtether the account is anonymised.
 * @property bool|null $IsBank Obsolete
 * @property int|null $IsCompetitor Indicates whether the account is a competitor
 * @property bool|null $IsExtraDuty Indicates whether a customer is eligible for extra duty
 * @property int|null $IsMailing Indicates if the account is excluded from mailing marketing information
 * @property bool|null $IsMember Obsolete
 * @property bool|null $IsPilot Indicates whether the account is a pilot account
 * @property bool|null $IsPurchase Obsolete
 * @property bool|null $IsReseller Indicates whether the account is a reseller
 * @property bool|null $IsSales Indicates whether the account is allowed for sales
 * @property bool|null $IsSupplier Indicates whether the account is a supplier
 * @property string|null $Language Language code
 * @property string|null $LanguageDescription Language description
 * @property float|null $Latitude Latitude (used by Google maps)
 * @property string|null $LeadPurpose Reference to Lead purpose of an account
 * @property string|null $LeadSource Reference to Lead source of an account
 * @property string|null $Logo Bytes of the logo image
 * @property string|null $LogoFileName The file name (without path, but with extension) of the image
 * @property string|null $LogoThumbnailUrl Thumbnail url of the logo
 * @property string|null $LogoUrl Url to retrieve the logo
 * @property float|null $Longitude Longitude (used by Google maps)
 * @property string|null $MainContact Reference to main contact person
 * @property CarbonImmutable|null $Modified Last modified date
 * @property string|null $Modifier User ID of modifier
 * @property string|null $ModifierFullName Name of modifier
 * @property string|null $Name Account name
 * @property string|null $OINNumber Dutch government identification number
 * @property string|null $Parent ID of the parent account
 * @property string|null $PayAsYouEarn Indicates the loan repayment plan for UK legislation
 * @property string|null $PaymentConditionPurchase Code of default payment condition for purchase
 * @property string|null $PaymentConditionPurchaseDescription Description of PaymentConditionPurchase
 * @property string|null $PaymentConditionSales Code of default payment condition for sales
 * @property string|null $PaymentConditionSalesDescription Description of PaymentConditionSales
 * @property string|null $PeppolIdentifier Peppol identifier user entered manually, corresponds to picked peppol adress
 * @property int|null $PeppolIdentifierType Peppol identifier type that user picked manually - GLN, COC, etc
 * @property string|null $Phone Phone number
 * @property string|null $PhoneExtension Phone number extention
 * @property string|null $Postcode Visit address postcode
 * @property string|null $PriceList Default sales price list for account
 * @property string|null $PurchaseCurrency Currency of purchase Take notes: If the currency code input is not in the active currencies, the value will be set to empty.
 * @property string|null $PurchaseCurrencyDescription Description of PurchaseCurrency
 * @property int|null $PurchaseLeadDays Indicates number of days required to receive a purchase. Acts as a default
 * @property string|null $PurchaseVATCode Default VAT code used for purchase entries
 * @property string|null $PurchaseVATCodeDescription Description of PurchaseVATCode
 * @property bool|null $RecepientOfCommissions Define the relation that should be taken in the official document of the rewarding fiscal fiches Belcotax
 * @property string|null $Remarks Remarks
 * @property string|null $Reseller ID of the reseller account. Conditions: the target account must have the property IsReseller turned on
 * @property string|null $ResellerCode Code of Reseller
 * @property string|null $ResellerName Name of Reseller
 * @property string|null $RSIN Fiscal number for NL legislation
 * @property string|null $SalesCurrency Currency of Sales used for Time & Billing Take notes: If the currency code input is not in the active currencies, the value will be set to e...
 * @property string|null $SalesCurrencyDescription Description of SalesCurrency
 * @property string|null $SalesTaxSchedule Obsolete
 * @property string|null $SalesTaxScheduleCode Obsolete
 * @property string|null $SalesTaxScheduleDescription Obsolete
 * @property string|null $SalesVATCode Default VAT code for a sales entry
 * @property string|null $SalesVATCodeDescription Description of SalesVATCode
 * @property string|null $SearchCode Search code
 * @property int|null $SecurityLevel Security level (0 - 100)
 * @property int|null $SeparateInvPerSubscription Indicates how invoices are generated from subscriptions. 0 = subscriptions belonging to the same customer are combined in a single invoice....
 * @property int|null $ShippingLeadDays Indicates the number of days it takes to send goods to the customer. Acts as a default
 * @property string|null $ShippingMethod Default shipping method
 * @property bool|null $ShowRemarkForSales Indicates whether to display Ordered by account's remarks when creating a new sales order
 * @property CarbonImmutable|null $StartDate Indicates in combination with the end date if the account is active
 * @property string|null $State State/Province/County code When changing the Country and the State is filled, the State must be assigned with a valid value from the selecte...
 * @property string|null $StateName Name of State
 * @property string|null $Status If the status field is filled this means the account is a customer. The value indicates the customer status. Possible values: A=None, S=Susp...
 * @property CarbonImmutable|null $StatusSince Obsolete
 * @property string|null $TradeName Trade name can be registered and shown with the client (for all legislations)
 * @property string|null $Type Account type: Values: A = Relation, D = Division
 * @property string|null $UniqueTaxpayerReference Unique taxpayer reference for UK legislation
 * @property string|null $VATLiability Indicates the VAT status of an account to be able to identify the relation that should be selected in the VAT debtor listing in Belgium
 * @property string|null $VATNumber The number under which the account is known at the Value Added Tax collection agency
 * @property string|null $Website Website of the account
 */
class Account extends Entity
{
    public const string PATH = 'crm/Accounts';

    public const array METHODS = ['GET', 'POST', 'PUT', 'DELETE'];

    public const ?string SCOPE = 'crm-accounts';

    public const bool WEBHOOK = true;

    public const array TYPES = [
        'ID' => 'guid',
        'Accountant' => 'guid',
        'AccountManager' => 'guid',
        'AccountManagerFullName' => 'string',
        'AccountManagerHID' => 'int',
        'ActivitySector' => 'guid',
        'ActivitySubSector' => 'guid',
        'AddressLine1' => 'string',
        'AddressLine2' => 'string',
        'AddressLine3' => 'string',
        'AutomaticProcessProposedEntry' => 'int',
        'Blocked' => 'bool',
        'BRIN' => 'guid',
        'BSN' => 'string',
        'BusinessType' => 'guid',
        'CanDropShip' => 'bool',
        'ChamberOfCommerce' => 'string',
        'City' => 'string',
        'Classification' => 'string',
        'Classification1' => 'guid',
        'Classification2' => 'guid',
        'Classification3' => 'guid',
        'Classification4' => 'guid',
        'Classification5' => 'guid',
        'Classification6' => 'guid',
        'Classification7' => 'guid',
        'Classification8' => 'guid',
        'ClassificationDescription' => 'string',
        'ClientGroup' => 'guid',
        'ClientGroupDescription' => 'string',
        'Code' => 'string',
        'CodeAtSupplier' => 'string',
        'CompanySize' => 'guid',
        'ConsolidationScenario' => 'int',
        'ControlledDate' => 'datetime',
        'Costcenter' => 'string',
        'CostcenterDescription' => 'string',
        'CostPaid' => 'int',
        'Country' => 'string',
        'CountryName' => 'string',
        'Created' => 'datetime',
        'Creator' => 'guid',
        'CreatorFullName' => 'string',
        'CreditLinePurchase' => 'float',
        'CreditLineSales' => 'float',
        'Currency' => 'string',
        'CustomerSince' => 'datetime',
        'CustomField' => 'string',
        'DatevCreditorCode' => 'string',
        'DatevDebtorCode' => 'string',
        'DeliveryAdvice' => 'int',
        'DiscountPurchase' => 'float',
        'DiscountSales' => 'float',
        'Division' => 'int',
        'Document' => 'guid',
        'DunsNumber' => 'string',
        'Email' => 'string',
        'EnableSalesPaymentLink' => 'bool',
        'EndDate' => 'datetime',
        'EORINumber' => 'string',
        'EstablishedDate' => 'datetime',
        'Fax' => 'string',
        'GLAccountPurchase' => 'guid',
        'GLAccountSales' => 'guid',
        'GLAP' => 'guid',
        'GLAR' => 'guid',
        'GlnNumber' => 'string',
        'HasWithholdingTaxSales' => 'bool',
        'IgnoreDatevWarningMessage' => 'bool',
        'IncotermAddressPurchase' => 'string',
        'IncotermAddressSales' => 'string',
        'IncotermCodePurchase' => 'string',
        'IncotermCodeSales' => 'string',
        'IncotermVersionPurchase' => 'int',
        'IncotermVersionSales' => 'int',
        'IntraStatArea' => 'string',
        'IntraStatDeliveryTerm' => 'string',
        'IntraStatSystem' => 'string',
        'IntraStatTransactionA' => 'string',
        'IntraStatTransactionB' => 'string',
        'IntraStatTransportMethod' => 'string',
        'InvoiceAccount' => 'guid',
        'InvoiceAccountCode' => 'string',
        'InvoiceAccountName' => 'string',
        'InvoiceAttachmentType' => 'int',
        'InvoicingMethod' => 'int',
        'IsAccountant' => 'int',
        'IsAgency' => 'int',
        'IsAnonymised' => 'int',
        'IsBank' => 'bool',
        'IsCompetitor' => 'int',
        'IsExtraDuty' => 'bool',
        'IsMailing' => 'int',
        'IsMember' => 'bool',
        'IsPilot' => 'bool',
        'IsPurchase' => 'bool',
        'IsReseller' => 'bool',
        'IsSales' => 'bool',
        'IsSupplier' => 'bool',
        'Language' => 'string',
        'LanguageDescription' => 'string',
        'Latitude' => 'float',
        'LeadPurpose' => 'guid',
        'LeadSource' => 'guid',
        'Logo' => 'binary',
        'LogoFileName' => 'string',
        'LogoThumbnailUrl' => 'string',
        'LogoUrl' => 'string',
        'Longitude' => 'float',
        'MainContact' => 'guid',
        'Modified' => 'datetime',
        'Modifier' => 'guid',
        'ModifierFullName' => 'string',
        'Name' => 'string',
        'OINNumber' => 'string',
        'Parent' => 'guid',
        'PayAsYouEarn' => 'string',
        'PaymentConditionPurchase' => 'string',
        'PaymentConditionPurchaseDescription' => 'string',
        'PaymentConditionSales' => 'string',
        'PaymentConditionSalesDescription' => 'string',
        'PeppolIdentifier' => 'string',
        'PeppolIdentifierType' => 'int',
        'Phone' => 'string',
        'PhoneExtension' => 'string',
        'Postcode' => 'string',
        'PriceList' => 'guid',
        'PurchaseCurrency' => 'string',
        'PurchaseCurrencyDescription' => 'string',
        'PurchaseLeadDays' => 'int',
        'PurchaseVATCode' => 'string',
        'PurchaseVATCodeDescription' => 'string',
        'RecepientOfCommissions' => 'bool',
        'Remarks' => 'string',
        'Reseller' => 'guid',
        'ResellerCode' => 'string',
        'ResellerName' => 'string',
        'RSIN' => 'string',
        'SalesCurrency' => 'string',
        'SalesCurrencyDescription' => 'string',
        'SalesTaxSchedule' => 'guid',
        'SalesTaxScheduleCode' => 'string',
        'SalesTaxScheduleDescription' => 'string',
        'SalesVATCode' => 'string',
        'SalesVATCodeDescription' => 'string',
        'SearchCode' => 'string',
        'SecurityLevel' => 'int',
        'SeparateInvPerSubscription' => 'int',
        'ShippingLeadDays' => 'int',
        'ShippingMethod' => 'guid',
        'ShowRemarkForSales' => 'bool',
        'StartDate' => 'datetime',
        'State' => 'string',
        'StateName' => 'string',
        'Status' => 'string',
        'StatusSince' => 'datetime',
        'TradeName' => 'string',
        'Type' => 'string',
        'UniqueTaxpayerReference' => 'string',
        'VATLiability' => 'string',
        'VATNumber' => 'string',
        'Website' => 'string',
    ];

    public const array RELATIONS = [
        'BankAccounts' => BankAccount::class,
    ];

    public const array REQUIRED = [
        'Name',
    ];

    public const array READ_ONLY = [
        'AccountManagerFullName',
        'AccountManagerHID',
        'BankAccounts',
        'BRIN',
        'Classification',
        'ClassificationDescription',
        'ClientGroupDescription',
        'Costcenter',
        'CostcenterDescription',
        'CostPaid',
        'CountryName',
        'Created',
        'Creator',
        'CreatorFullName',
        'Currency',
        'CustomerSince',
        'CustomField',
        'Division',
        'Document',
        'DunsNumber',
        'InvoiceAccountCode',
        'InvoiceAccountName',
        'IsAnonymised',
        'IsBank',
        'IsMember',
        'IsPurchase',
        'IsSales',
        'LanguageDescription',
        'LogoThumbnailUrl',
        'LogoUrl',
        'Modified',
        'Modifier',
        'ModifierFullName',
        'PaymentConditionPurchaseDescription',
        'PaymentConditionSalesDescription',
        'PurchaseCurrencyDescription',
        'PurchaseVATCodeDescription',
        'ResellerCode',
        'ResellerName',
        'SalesCurrencyDescription',
        'SalesTaxScheduleCode',
        'SalesTaxScheduleDescription',
        'SalesVATCodeDescription',
        'StateName',
        'StatusSince',
        'Type',
    ];

    public const array CREATE_ONLY = [
        'ID',
    ];

    public const array PADDED = ['Code' => 18];

    public const ?array FILTERABLE = [
        'ID',
        'Accountant',
        'AccountManager',
        'AddressLine1',
        'AddressLine2',
        'AddressLine3',
        'Blocked',
        'BRIN',
        'BSN',
        'ChamberOfCommerce',
        'City',
        'Classification',
        'Classification1',
        'Classification2',
        'Classification3',
        'Classification4',
        'Classification5',
        'Classification6',
        'Classification7',
        'Classification8',
        'Code',
        'CodeAtSupplier',
        'Country',
        'Created',
        'Email',
        'EndDate',
        'EORINumber',
        'Fax',
        'InvoiceAccount',
        'IsAccountant',
        'IsReseller',
        'IsSales',
        'IsSupplier',
        'MainContact',
        'Modified',
        'Name',
        'Parent',
        'Phone',
        'Postcode',
        'PriceList',
        'Reseller',
        'RSIN',
        'SearchCode',
        'StartDate',
        'Status',
        'Type',
        'VATNumber',
    ];
}
