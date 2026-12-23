<?php

declare(strict_types=1);

namespace Pdik\ExactOnline\Entities\System;

use Pdik\ExactOnline\Entities\Entity;

/**
 * /api/v1/current/Me (GET)
 *
 * @see https://start.exactonline.nl/docs/HlpRestAPIResourcesDetails.aspx?name=SystemSystemMe
 *
 * @property string|null $UserID Primary key
 * @property int|null $AccountingDivision Accounting division number
 * @property int|null $CurrentDivision Division number that is currently used in the API. You should use a division number in the url
 * @property string|null $CustomerCode Account code of the logged in user.
 * @property string|null $DivisionCustomer Owner account of the division
 * @property string|null $DivisionCustomerCode Owner account code of the division
 * @property string|null $DivisionCustomerName Owner account name of the division
 * @property string|null $DivisionCustomerSiretNumber Owner account SIRET Number of the division for French legislation
 * @property string|null $DivisionCustomerVatNumber Owner account VAT Number of the division
 * @property int|null $DossierDivision Dossier division number (optional)
 * @property string|null $Email Email address of the user
 * @property string|null $EmployeeID Employee ID
 * @property string|null $FirstName First name
 * @property string|null $FullName Full name of the user
 * @property string|null $Gender Gender: M=Male, V=Female, O=Unknown
 * @property string|null $Initials Initials
 * @property bool|null $IsClientUser Client user of an accountant: either a portal user or a non-accountant user with his own license (internal use)
 * @property bool|null $IsEmployeeSelfServiceUser Employee user with limited access and specific start page
 * @property bool|null $IsMyFirmLiteUser MyFirm lite user of accountant with limited access and specific start page (internal use)
 * @property bool|null $IsMyFirmPortalUser MyFirm user of accountant with limited access and specific start page (internal use)
 * @property bool|null $IsOEIMigrationMandatory Determines whether one exact identity migration is mandatory for the user. True - User does have to migrate, False - User does not have to m...
 * @property bool|null $IsStarterUser Starter user with limited access and specific start page (internal use)
 * @property string|null $Language Language spoken by this user
 * @property string|null $LanguageCode Language (culture) that is used in Exact Online
 * @property string|null $LastName Last name
 * @property int|null $Legislation Legislation
 * @property string|null $MiddleName Middle name
 * @property string|null $Mobile Mobile phone
 * @property string|null $Nationality Nationality
 * @property string|null $PackageCode Package code used in the customers license
 * @property string|null $Phone Phone number
 * @property string|null $PhoneExtension Phone number extension
 * @property string|null $PictureUrl Url that can be used to retrieve the picture of the user
 * @property string|null $ServerTime The current date and time in Exact Online
 * @property float|null $ServerUtcOffset The time difference with UTC in seconds
 * @property string|null $ThumbnailPicture Binary thumbnail picture of this user (This property will never return value and will be removed in the near future.)
 * @property string|null $ThumbnailPictureFormat File type of the picture (This property will never return value and will be removed in the near future.)
 * @property string|null $Title Title
 * @property string|null $UserName Login name of the user. If the user logs in with One Exact Identity, the login name is in the email address field
 */
class Me extends Entity
{
    public const string PATH = 'current/Me';

    public const array METHODS = ['GET'];

    public const array KEY = ['UserID'];

    public const ?string SCOPE = '-';

    public const string PREFIX = '';

    public const array TYPES = [
        'UserID' => 'guid',
        'AccountingDivision' => 'int',
        'CurrentDivision' => 'int',
        'CustomerCode' => 'string',
        'DivisionCustomer' => 'guid',
        'DivisionCustomerCode' => 'string',
        'DivisionCustomerName' => 'string',
        'DivisionCustomerSiretNumber' => 'string',
        'DivisionCustomerVatNumber' => 'string',
        'DossierDivision' => 'int',
        'Email' => 'string',
        'EmployeeID' => 'guid',
        'FirstName' => 'string',
        'FullName' => 'string',
        'Gender' => 'string',
        'Initials' => 'string',
        'IsClientUser' => 'bool',
        'IsEmployeeSelfServiceUser' => 'bool',
        'IsMyFirmLiteUser' => 'bool',
        'IsMyFirmPortalUser' => 'bool',
        'IsOEIMigrationMandatory' => 'bool',
        'IsStarterUser' => 'bool',
        'Language' => 'string',
        'LanguageCode' => 'string',
        'LastName' => 'string',
        'Legislation' => 'int64',
        'MiddleName' => 'string',
        'Mobile' => 'string',
        'Nationality' => 'string',
        'PackageCode' => 'string',
        'Phone' => 'string',
        'PhoneExtension' => 'string',
        'PictureUrl' => 'string',
        'ServerTime' => 'string',
        'ServerUtcOffset' => 'float',
        'ThumbnailPicture' => 'binary',
        'ThumbnailPictureFormat' => 'string',
        'Title' => 'string',
        'UserName' => 'string',
    ];
}
