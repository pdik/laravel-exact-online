<?php

declare(strict_types=1);

namespace Pdik\ExactOnline\Entities\Crm;

use Carbon\CarbonImmutable;
use Pdik\ExactOnline\Entities\Entity;

/**
 * /api/v1/{division}/crm/Contacts (GET, POST, PUT, DELETE)
 *
 * @see https://start.exactonline.nl/docs/HlpRestAPIResourcesDetails.aspx?name=CRMContacts
 *
 * @property string|null $ID Primary key
 * @property string|null $Account The account to which the contact belongs
 * @property bool|null $AccountIsCustomer Indicates if account is a customer
 * @property bool|null $AccountIsSupplier Indicates if account is a supplier
 * @property string|null $AccountMainContact Reference to the main contact of the account
 * @property string|null $AccountName Name of the account
 * @property string|null $AddressLine2 Second address line
 * @property string|null $AddressStreet Street name of the address
 * @property string|null $AddressStreetNumber Street number of the address
 * @property string|null $AddressStreetNumberSuffix Street number suffix of the address
 * @property int|null $AllowMailing Obsolete
 * @property CarbonImmutable|null $BirthDate Birth date
 * @property string|null $BirthName Obsolete. Please don't use this field anymore as it may overwrite LastName.
 * @property string|null $BirthNamePrefix Obsolete. Please don't use this field anymore as it may overwrite MiddleName.
 * @property string|null $BirthPlace Birth place
 * @property string|null $BusinessEmail Email address of the contact
 * @property string|null $BusinessFax Fax of the contact
 * @property string|null $BusinessMobile Mobile of the contact
 * @property string|null $BusinessPhone Phone of the contact
 * @property string|null $BusinessPhoneExtension Phone extension of the contact
 * @property string|null $City City
 * @property string|null $Code Code of the account
 * @property string|null $Country Country code
 * @property CarbonImmutable|null $Created Creation date
 * @property string|null $Creator User ID of the creator
 * @property string|null $CreatorFullName Name of the creator
 * @property string|null $CustomField Custom field endpoint. Provided only for the Exact Online Premium users.
 * @property int|null $Division Division code
 * @property string|null $Email Email address of the contact
 * @property CarbonImmutable|null $EndDate End date
 * @property string|null $FirstName First name. Provide at least first name or last name to create a new contact
 * @property string|null $FullName Full name (First name Middle name Last name)
 * @property string|null $Gender Gender
 * @property int|null $HID Contact ID
 * @property CarbonImmutable|null $IdentificationDate Identification date
 * @property string|null $IdentificationDocument Reference to the identification document of the contact
 * @property string|null $IdentificationUser Reference to the user responsible for identification
 * @property string|null $Initials Initials
 * @property int|null $IsAnonymised Indicates whether the contact is anonymised.
 * @property bool|null $IsMailingExcluded Indicates whether contacts are excluded from the marketing list
 * @property bool|null $IsMainContact Indicates if this is the main contact of the linked account
 * @property string|null $JobTitleDescription Jobtitle of the contact
 * @property string|null $Language Language code
 * @property string|null $LastName Last name. Provide at least first name or last name to create a new contact
 * @property string|null $LeadPurpose Reference to purpose of an contact
 * @property string|null $LeadSource Reference to source of an contact
 * @property string|null $MarketingNotes The user should be able to do a full text search on these notes to gather contacts for a marketing campaign
 * @property string|null $MiddleName Middle name
 * @property string|null $Mobile Business phone of the contact
 * @property CarbonImmutable|null $Modified Last modified date
 * @property string|null $Modifier User ID of modifier
 * @property string|null $ModifierFullName Name of the last modifier
 * @property string|null $Nationality Nationality
 * @property string|null $Notes Extra remarks
 * @property string|null $PartnerName Last name of partner
 * @property string|null $PartnerNamePrefix Middlename of partner
 * @property string|null $Person Reference to the personal information of this contact such as name, gender, address etc.
 * @property string|null $Phone Phone of the contact
 * @property string|null $PhoneExtension Phone extension of the contact
 * @property string|null $Picture This field is write-only. The picture can be downloaded through PictureUrl and PictureThumbnailUrl.
 * @property string|null $PictureName Filename of the picture
 * @property string|null $PictureThumbnailUrl Url to retrieve the picture thumbnail
 * @property string|null $PictureUrl Url to retrieve the picture
 * @property string|null $Postcode Postcode
 * @property string|null $SocialSecurityNumber Social security number
 * @property CarbonImmutable|null $StartDate Start date
 * @property string|null $State State
 * @property string|null $Title Title
 * @property string|null $TitleAbbreviation TitleAbbreviation
 * @property string|null $TitleDescription TitleDescription
 */
class Contact extends Entity
{
    public const string PATH = 'crm/Contacts';

    public const array METHODS = ['GET', 'POST', 'PUT', 'DELETE'];

    public const ?string SCOPE = 'crm-accounts';

    public const bool WEBHOOK = true;

    public const array TYPES = [
        'ID' => 'guid',
        'Account' => 'guid',
        'AccountIsCustomer' => 'bool',
        'AccountIsSupplier' => 'bool',
        'AccountMainContact' => 'guid',
        'AccountName' => 'string',
        'AddressLine2' => 'string',
        'AddressStreet' => 'string',
        'AddressStreetNumber' => 'string',
        'AddressStreetNumberSuffix' => 'string',
        'AllowMailing' => 'int',
        'BirthDate' => 'datetime',
        'BirthName' => 'string',
        'BirthNamePrefix' => 'string',
        'BirthPlace' => 'string',
        'BusinessEmail' => 'string',
        'BusinessFax' => 'string',
        'BusinessMobile' => 'string',
        'BusinessPhone' => 'string',
        'BusinessPhoneExtension' => 'string',
        'City' => 'string',
        'Code' => 'string',
        'Country' => 'string',
        'Created' => 'datetime',
        'Creator' => 'guid',
        'CreatorFullName' => 'string',
        'CustomField' => 'string',
        'Division' => 'int',
        'Email' => 'string',
        'EndDate' => 'datetime',
        'FirstName' => 'string',
        'FullName' => 'string',
        'Gender' => 'string',
        'HID' => 'int',
        'IdentificationDate' => 'datetime',
        'IdentificationDocument' => 'guid',
        'IdentificationUser' => 'guid',
        'Initials' => 'string',
        'IsAnonymised' => 'int',
        'IsMailingExcluded' => 'bool',
        'IsMainContact' => 'bool',
        'JobTitleDescription' => 'string',
        'Language' => 'string',
        'LastName' => 'string',
        'LeadPurpose' => 'guid',
        'LeadSource' => 'guid',
        'MarketingNotes' => 'string',
        'MiddleName' => 'string',
        'Mobile' => 'string',
        'Modified' => 'datetime',
        'Modifier' => 'guid',
        'ModifierFullName' => 'string',
        'Nationality' => 'string',
        'Notes' => 'string',
        'PartnerName' => 'string',
        'PartnerNamePrefix' => 'string',
        'Person' => 'guid',
        'Phone' => 'string',
        'PhoneExtension' => 'string',
        'Picture' => 'binary',
        'PictureName' => 'string',
        'PictureThumbnailUrl' => 'string',
        'PictureUrl' => 'string',
        'Postcode' => 'string',
        'SocialSecurityNumber' => 'string',
        'StartDate' => 'datetime',
        'State' => 'string',
        'Title' => 'string',
        'TitleAbbreviation' => 'string',
        'TitleDescription' => 'string',
    ];

    public const array REQUIRED = [
        'Account',
        'FirstName',
        'LastName',
    ];

    public const array READ_ONLY = [
        'AccountIsCustomer',
        'AccountIsSupplier',
        'AccountMainContact',
        'AccountName',
        'AddressLine2',
        'AddressStreet',
        'AddressStreetNumber',
        'AddressStreetNumberSuffix',
        'AllowMailing',
        'City',
        'Code',
        'Country',
        'Created',
        'Creator',
        'CreatorFullName',
        'CustomField',
        'Division',
        'FullName',
        'IsAnonymised',
        'IsMainContact',
        'Modified',
        'Modifier',
        'ModifierFullName',
        'PartnerName',
        'PartnerNamePrefix',
        'PhoneExtension',
        'PictureThumbnailUrl',
        'PictureUrl',
        'Postcode',
        'State',
        'TitleAbbreviation',
        'TitleDescription',
    ];

    public const array CREATE_ONLY = [
        'ID',
    ];
}
