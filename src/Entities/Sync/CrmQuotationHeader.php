<?php

declare(strict_types=1);

namespace Pdik\ExactOnline\Entities\Sync;

use Carbon\CarbonImmutable;
use Pdik\ExactOnline\Entities\Entity;

/**
 * /api/v1/{division}/sync/CRM/QuotationHeaders (GET)
 *
 * @see https://start.exactonline.nl/docs/HlpRestAPIResourcesDetails.aspx?name=SyncCRMQuotationHeaders
 *
 * @property int|null $Timestamp Timestamp
 * @property float|null $AmountDC Amount in the default currency of the company
 * @property float|null $AmountDiscount Discount amount in the currency of the transaction
 * @property float|null $AmountDiscountExclVat Discount amount excluding VAT in the currency of the transaction
 * @property float|null $AmountFC Amount in the currency of the transaction
 * @property CarbonImmutable|null $CloseDate Date on which the customer accepted or rejected the quotation version
 * @property CarbonImmutable|null $ClosingDate Date on which you expect to close/win the deal
 * @property CarbonImmutable|null $Created Date and time on which the quotation was created
 * @property string|null $Creator User ID of the creator
 * @property string|null $CreatorFullName Name of the creator
 * @property string|null $Currency The currency of the quotation
 * @property string|null $DeliveryAccount The account where the items should delivered
 * @property string|null $DeliveryAccountCode The code of the delivery account
 * @property string|null $DeliveryAccountContact The contact person of the delivery account
 * @property string|null $DeliveryAccountContactFullName Full name of the delivery account contact person
 * @property string|null $DeliveryAccountName The name of the delivery account
 * @property string|null $DeliveryAddress The id of the delivery address
 * @property CarbonImmutable|null $DeliveryDate The date of the delivery
 * @property string|null $Description By default this contains the item description
 * @property float|null $Discount Discount given on the default price. This is stored as a fraction. ie 5.5% is stored as .055
 * @property int|null $Division Division code
 * @property string|null $Document Document linked to the quotation
 * @property string|null $DocumentSubject The subject of the document
 * @property CarbonImmutable|null $DueDate Date after which the quotation is no longer valid
 * @property string|null $ID Primary key
 * @property string|null $IncotermAddress Address of Incoterm
 * @property string|null $IncotermCode Code of Incoterm
 * @property int|null $IncotermVersion Version of Incoterm Supported version for Incoterms : 2010, 2020
 * @property string|null $InvoiceAccount The account to which the invoice is sent
 * @property string|null $InvoiceAccountCode The code of the invoice account
 * @property string|null $InvoiceAccountContact The contact person of the invoice account
 * @property string|null $InvoiceAccountContactFullName Full name of the invoice account contact person
 * @property string|null $InvoiceAccountName The name of the invoice account
 * @property CarbonImmutable|null $Modified Date and time on which the quotation was last modified
 * @property string|null $Modifier User ID of the modifier
 * @property string|null $ModifierFullName Name of the modifier
 * @property string|null $Notes Extra notes
 * @property string|null $Opportunity Opportunity linked to the quotation
 * @property string|null $OpportunityName The name of the opportunity
 * @property string|null $OrderAccount The account that requested the quotation
 * @property string|null $OrderAccountCode The code of the order account
 * @property string|null $OrderAccountContact The contact person of the order account
 * @property string|null $OrderAccountContactFullName Full name of the order account contact person
 * @property string|null $OrderAccountName The name of the order account
 * @property string|null $PaymentCondition Payment condition code
 * @property string|null $PaymentConditionDescription Payment condition description
 * @property string|null $Project The project linked to the quotation
 * @property string|null $ProjectCode The code of the project
 * @property string|null $ProjectDescription The description of the project
 * @property CarbonImmutable|null $QuotationDate Date on which the quotation version is entered or printed. Both during entering and printing this date can be adjusted
 * @property string|null $QuotationID Identifies the quotation. All the lines of a quotation have the same QuotationID
 * @property int|null $QuotationNumber Unique number to indentify the quotation. By default this number is based on the setting for first available number
 * @property string|null $Remarks Extra text that can be added to the quotation
 * @property string|null $SalesChannel ID of Sales channel.
 * @property string|null $SalesChannelCode Code of Sales channel.
 * @property string|null $SalesChannelDescription Description of Sales channel.
 * @property string|null $SalesPerson The user that is responsible for the quotation version
 * @property string|null $SalesPersonFullName Full name of the sales person
 * @property string|null $SelectionCode ID of selection code. Only supported by the Plus, Professional and Premium for Wholesale & Distribution and Manufacturing
 * @property string|null $SelectionCodeCode Code of selection code
 * @property string|null $SelectionCodeDescription Description of selection code
 * @property string|null $ShippingMethod Shipping method ID
 * @property string|null $ShippingMethodDescription Shipping method description
 * @property int|null $Status The status of the quotation version. 5 = Rejected, 6 = Reviewed and closed, 10 = Recovery, 20 = Draft, 25 = Open, 35 = Processing... , 40 =...
 * @property string|null $StatusDescription The description of the status
 * @property int|null $VersionNumber Number indicating the different reviews which are made for the quotation
 * @property string|null $YourRef The number by which this quotation is identified by the order account
 */
class CrmQuotationHeader extends Entity
{
    public const string PATH = 'sync/CRM/QuotationHeaders';

    public const array METHODS = ['GET'];

    public const array KEY = ['Timestamp'];

    public const ?string SCOPE = 'crm-quotes';

    public const array TYPES = [
        'Timestamp' => 'int64',
        'AmountDC' => 'float',
        'AmountDiscount' => 'float',
        'AmountDiscountExclVat' => 'float',
        'AmountFC' => 'float',
        'CloseDate' => 'datetime',
        'ClosingDate' => 'datetime',
        'Created' => 'datetime',
        'Creator' => 'guid',
        'CreatorFullName' => 'string',
        'Currency' => 'string',
        'DeliveryAccount' => 'guid',
        'DeliveryAccountCode' => 'string',
        'DeliveryAccountContact' => 'guid',
        'DeliveryAccountContactFullName' => 'string',
        'DeliveryAccountName' => 'string',
        'DeliveryAddress' => 'guid',
        'DeliveryDate' => 'datetime',
        'Description' => 'string',
        'Discount' => 'float',
        'Division' => 'int',
        'Document' => 'guid',
        'DocumentSubject' => 'string',
        'DueDate' => 'datetime',
        'ID' => 'guid',
        'IncotermAddress' => 'string',
        'IncotermCode' => 'string',
        'IncotermVersion' => 'int',
        'InvoiceAccount' => 'guid',
        'InvoiceAccountCode' => 'string',
        'InvoiceAccountContact' => 'guid',
        'InvoiceAccountContactFullName' => 'string',
        'InvoiceAccountName' => 'string',
        'Modified' => 'datetime',
        'Modifier' => 'guid',
        'ModifierFullName' => 'string',
        'Notes' => 'string',
        'Opportunity' => 'guid',
        'OpportunityName' => 'string',
        'OrderAccount' => 'guid',
        'OrderAccountCode' => 'string',
        'OrderAccountContact' => 'guid',
        'OrderAccountContactFullName' => 'string',
        'OrderAccountName' => 'string',
        'PaymentCondition' => 'string',
        'PaymentConditionDescription' => 'string',
        'Project' => 'guid',
        'ProjectCode' => 'string',
        'ProjectDescription' => 'string',
        'QuotationDate' => 'datetime',
        'QuotationID' => 'guid',
        'QuotationNumber' => 'int',
        'Remarks' => 'string',
        'SalesChannel' => 'guid',
        'SalesChannelCode' => 'string',
        'SalesChannelDescription' => 'string',
        'SalesPerson' => 'guid',
        'SalesPersonFullName' => 'string',
        'SelectionCode' => 'guid',
        'SelectionCodeCode' => 'string',
        'SelectionCodeDescription' => 'string',
        'ShippingMethod' => 'guid',
        'ShippingMethodDescription' => 'string',
        'Status' => 'int',
        'StatusDescription' => 'string',
        'VersionNumber' => 'int',
        'YourRef' => 'string',
    ];
}
