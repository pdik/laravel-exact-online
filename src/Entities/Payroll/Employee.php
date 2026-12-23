<?php

declare(strict_types=1);

namespace Pdik\ExactOnline\Entities\Payroll;

use Carbon\CarbonImmutable;
use Pdik\ExactOnline\Entities\Entity;

/**
 * /api/v1/{division}/payroll/Employees (GET)
 *
 * @see https://start.exactonline.nl/docs/HlpRestAPIResourcesDetails.aspx?name=PayrollEmployees
 *
 * @property string|null $ID Primary key
 * @property int|null $ActiveEmployment Obsolete
 * @property string|null $AddressLine2 Second address line Note: The value is only returned if user has any of the following roles: View user Enter variable payroll mutations Mana...
 * @property string|null $AddressLine3 Third address line Note: The value is only returned if user has any of the following roles: View user Enter variable payroll mutations Manag...
 * @property string|null $AddressStreet Street of address Note: The value is only returned if user has any of the following roles: View user Enter variable payroll mutations Manage...
 * @property string|null $AddressStreetNumber Street number of address Note: The value is only returned if user has any of the following roles: View user Enter variable payroll mutations...
 * @property string|null $AddressStreetNumberSuffix Street number suffix of address Note: The value is only returned if user has any of the following roles: View user Enter variable payroll mu...
 * @property CarbonImmutable|null $BirthDate Birth date Note: The value is only returned if user has any of the following roles: View user Enter variable payroll mutations Manage employ...
 * @property string|null $BirthName Birth name
 * @property string|null $BirthNamePrefix Birth middle name
 * @property string|null $BirthPlace Birth place Note: The value is only returned if user has any of the following roles: View user Enter variable payroll mutations Manage emplo...
 * @property string|null $BusinessEmail Email of the employee at the office
 * @property string|null $BusinessFax Fax number of the employee at the office
 * @property string|null $BusinessMobile Office mobile number of the employee
 * @property string|null $BusinessPhone Phone number of the employee at the office
 * @property string|null $BusinessPhoneExtension Phone extension of the employee at the office
 * @property string|null $CASONumber Obsolete
 * @property string|null $City City Note: The value is only returned if user has any of the following roles: View user Enter variable payroll mutations Manage employees An...
 * @property string|null $Code Code of the employee
 * @property string|null $Country Country code Note: The value is only returned if user has any of the following roles: View user Enter variable payroll mutations Manage empl...
 * @property CarbonImmutable|null $Created Creation date
 * @property string|null $Creator User ID of creator
 * @property string|null $CreatorFullName Name of creator
 * @property string|null $Customer Customer ID
 * @property string|null $CustomField Custom field endpoint. Provided only for the Exact Online Premium users.
 * @property int|null $Division Division code
 * @property string|null $Email Page: User maintenance page; Section: Personal E-mail address of a user. If employee is linked to a user, the user email is stored in this p...
 * @property int|null $EmployeeHID Employee number
 * @property CarbonImmutable|null $EndDate End date of the employee
 * @property string|null $FirstName First name of the employee
 * @property string|null $FullName Full name of the employee
 * @property string|null $Gender Gender
 * @property int|null $HID Numeric ID of the employee
 * @property string|null $Initials Initials
 * @property bool|null $IsActive IsActive
 * @property int|null $IsAnonymised Indicates whether the employee is anonymised.
 * @property string|null $Language Language code
 * @property string|null $LastName Last name
 * @property string|null $LocationDescription Description of the location of the employee (where am I?)
 * @property string|null $Manager Direct manager of the employee Note: The manager must be in the same division as the employee The manager should not be subordinate of their...
 * @property CarbonImmutable|null $MaritalDate Date of marriage Note: The value is only returned if user has any of the following roles: View user Enter variable payroll mutations Manage...
 * @property int|null $MaritalStatus Marital status Note: The value is only returned if user has any of the following roles: View user Enter variable payroll mutations Manage em...
 * @property string|null $MiddleName Middle name
 * @property string|null $Mobile Mobile phone Note: The value is only returned if user has any of the following roles: View user Enter variable payroll mutations Manage empl...
 * @property CarbonImmutable|null $Modified Last modified date
 * @property string|null $Modifier User ID of modifier
 * @property string|null $ModifierFullName Name of modifier
 * @property string|null $Municipality Obsolete
 * @property int|null $NameComposition
 * @property string|null $Nationality Nationality Note: The value is only returned if user has any of the following roles: View user Enter variable payroll mutations Manage emplo...
 * @property string|null $NickName Nick name
 * @property string|null $Notes Additional notes
 * @property string|null $PartnerName Name of partner Note: The value is only returned if user has any of the following roles: View user Enter variable payroll mutations Manage e...
 * @property string|null $PartnerNamePrefix Middle name of partner Note: The value is only returned if user has any of the following roles: View user Enter variable payroll mutations M...
 * @property string|null $Person Reference to the persons table in which the personal data of the employee is stored
 * @property string|null $Phone Phone number Note: The value is only returned if user has any of the following roles: View user Enter variable payroll mutations Manage empl...
 * @property string|null $PhoneExtension Phone number extension Note: The value is only returned if user has any of the following roles: View user Enter variable payroll mutations M...
 * @property string|null $Picture Bytes of the logo image
 * @property string|null $PictureFileName Filename of picture
 * @property string|null $PictureThumbnailUrl Thumbnail url of the picture
 * @property string|null $PictureUrl Url of picture
 * @property string|null $Postcode Postcode Note: The value is only returned if user has any of the following roles: View user Enter variable payroll mutations Manage employee...
 * @property string|null $PrivateEmail Section: Personal Personal e-mail address of the employee. Note: The value is only returned if user has any of the following roles: View use...
 * @property string|null $SocialSecurityNumber Social security number Note: The value is only returned if user has any of the following roles: View user Enter variable payroll mutations M...
 * @property CarbonImmutable|null $StartDate Start date of the employee
 * @property string|null $State State Note: The value is only returned if user has any of the following roles: View user Enter variable payroll mutations Manage employees A...
 * @property string|null $TaxIdentificationNumber Tax identification number Note: The value is only returned if user has any of the following roles: View user Enter variable payroll mutation...
 * @property string|null $Title Title
 * @property string|null $User User ID of employee
 * @property string|null $UserFullName Name of user
 */
class Employee extends Entity
{
    public const string PATH = 'payroll/Employees';

    public const array METHODS = ['GET'];

    public const ?string SCOPE = 'hrm-payroll';

    public const array TYPES = [
        'ID' => 'guid',
        'ActiveEmployment' => 'int',
        'AddressLine2' => 'string',
        'AddressLine3' => 'string',
        'AddressStreet' => 'string',
        'AddressStreetNumber' => 'string',
        'AddressStreetNumberSuffix' => 'string',
        'BirthDate' => 'datetime',
        'BirthName' => 'string',
        'BirthNamePrefix' => 'string',
        'BirthPlace' => 'string',
        'BusinessEmail' => 'string',
        'BusinessFax' => 'string',
        'BusinessMobile' => 'string',
        'BusinessPhone' => 'string',
        'BusinessPhoneExtension' => 'string',
        'CASONumber' => 'string',
        'City' => 'string',
        'Code' => 'string',
        'Country' => 'string',
        'Created' => 'datetime',
        'Creator' => 'guid',
        'CreatorFullName' => 'string',
        'Customer' => 'guid',
        'CustomField' => 'string',
        'Division' => 'int',
        'Email' => 'string',
        'EmployeeHID' => 'int',
        'EndDate' => 'datetime',
        'FirstName' => 'string',
        'FullName' => 'string',
        'Gender' => 'string',
        'HID' => 'int',
        'Initials' => 'string',
        'IsActive' => 'bool',
        'IsAnonymised' => 'int',
        'Language' => 'string',
        'LastName' => 'string',
        'LocationDescription' => 'string',
        'Manager' => 'guid',
        'MaritalDate' => 'datetime',
        'MaritalStatus' => 'int',
        'MiddleName' => 'string',
        'Mobile' => 'string',
        'Modified' => 'datetime',
        'Modifier' => 'guid',
        'ModifierFullName' => 'string',
        'Municipality' => 'string',
        'NameComposition' => 'int',
        'Nationality' => 'string',
        'NickName' => 'string',
        'Notes' => 'string',
        'PartnerName' => 'string',
        'PartnerNamePrefix' => 'string',
        'Person' => 'guid',
        'Phone' => 'string',
        'PhoneExtension' => 'string',
        'Picture' => 'binary',
        'PictureFileName' => 'string',
        'PictureThumbnailUrl' => 'string',
        'PictureUrl' => 'string',
        'Postcode' => 'string',
        'PrivateEmail' => 'string',
        'SocialSecurityNumber' => 'string',
        'StartDate' => 'datetime',
        'State' => 'string',
        'TaxIdentificationNumber' => 'string',
        'Title' => 'string',
        'User' => 'guid',
        'UserFullName' => 'string',
    ];
}
