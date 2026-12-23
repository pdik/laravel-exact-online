<?php

declare(strict_types=1);

namespace Pdik\ExactOnline\Entities\System;

use Carbon\CarbonImmutable;
use Pdik\ExactOnline\Entities\Entity;

/**
 * /api/v1/{division}/system/GetMostRecentlyUsedDivisions (GET)
 *
 * @see https://start.exactonline.nl/docs/HlpRestAPIResourcesDetails.aspx?name=SystemSystemGetMostRecentlyUsedDivisions
 *
 * @property int|null $Code Primary key
 * @property string|null $AddressLine1 Address line 1
 * @property string|null $AddressLine2 Address line 2
 * @property string|null $AddressLine3 Address line 3
 * @property CarbonImmutable|null $ArchiveDate Date on which the division is archived
 * @property int|null $BlockingStatus Values: 0 = Not blocked, 1 = Backup/restore, 2 = Conversion busy, 3 = Conversion shadow, 4 = Conversion waiting, 5 = Copy data waiting, 6 =...
 * @property string|null $BusinessTypeCode Business type code
 * @property string|null $BusinessTypeDescription Business type description
 * @property string|null $ChamberOfCommerceEstablishment Chamber of commerce establishment
 * @property string|null $ChamberOfCommerceNumber Chamber of commerce number
 * @property string|null $City City
 * @property mixed $Class_01 First division classification. User should have access rights to view division classifications.
 * @property mixed $Class_02 Second division classification. User should have access rights to view division classifications.
 * @property mixed $Class_03 Third division classification. User should have access rights to view division classifications.
 * @property mixed $Class_04 Fourth division classification. User should have access rights to view division classifications.
 * @property mixed $Class_05 Fifth division classification. User should have access rights to view division classifications.
 * @property string|null $CompanySizeCode Company size code
 * @property string|null $CompanySizeDescription Company size description
 * @property string|null $Country Country of the division. Is used for determination of legislation
 * @property CarbonImmutable|null $Created Creation date
 * @property string|null $Creator User ID of creator
 * @property string|null $CreatorFullName Name of the creator
 * @property string|null $Currency Default currency
 * @property bool|null $Current True when this division is most recently used by the API
 * @property string|null $Customer Owner account of the division
 * @property string|null $CustomerCode Owner account code of the division
 * @property string|null $CustomerName Owner account name of the division
 * @property string|null $DatevAccountantNumber Accountant number DATEV (Germany)
 * @property string|null $DatevClientNumber Client number DATEV (Germany)
 * @property string|null $Description Description
 * @property CarbonImmutable|null $DivisionHRLinkUnlinkDate Date when the division was linked or unlinked to Exact Online HR. Please resync all data when this value changes because value of Timestamp...
 * @property CarbonImmutable|null $DivisionMoveDate Date when the division was moved. Please resync all data when this value changes because value of Timestamp is regenerated.
 * @property string|null $Email Email address
 * @property string|null $Fax Fax number
 * @property int|null $Hid Company number that is assigned by the customer
 * @property bool|null $IsDossierDivision True if the division is a dossier division
 * @property bool|null $IsHRDivision True if the division is linked to Exact Online HR
 * @property bool|null $IsMainDivision True if the division is the main division
 * @property bool|null $IsPracticeDivision True if the division is a practice division
 * @property string|null $Legislation Legislation
 * @property CarbonImmutable|null $Modified Last modified date
 * @property string|null $Modifier User ID of modifier
 * @property string|null $ModifierFullName Name of the last modifier
 * @property string|null $OBNumber The soletrader VAT number used for offical returns to tax authority
 * @property string|null $Phone Phone number
 * @property string|null $Postcode Postcode
 * @property string|null $SbiCode SBI code
 * @property string|null $SbiDescription SBI description
 * @property string|null $SectorCode Sector code
 * @property string|null $SectorDescription Sector description
 * @property float|null $ShareCapital the part of the capital of a company that comes from the issue of shares (France)
 * @property string|null $SiretNumber An INSEE code which allows the geographic identification of the company. (France)
 * @property CarbonImmutable|null $StartDate Date on which the division becomes active
 * @property string|null $State State/Province code
 * @property int|null $Status Follow the Division Status 0 for Inactive, 1 for Active and 2 for Archived Divisions
 * @property string|null $SubsectorCode Subsector code
 * @property string|null $SubsectorDescription Subsector description
 * @property string|null $TaxOfficeNumber Number of your local tax authority (Germany)
 * @property string|null $TaxReferenceNumber Local tax reference number (Germany)
 * @property string|null $TemplateCode Division template code
 * @property string|null $VATNumber The number under which the account is known at the Value Added Tax collection agency
 * @property string|null $Website Customer value, hyperlink to external website
 */
class GetMostRecentlyUsedDivision extends Entity
{
    public const string PATH = 'system/GetMostRecentlyUsedDivisions';

    public const array METHODS = ['GET'];

    public const array KEY = ['Code'];

    public const ?string SCOPE = 'organization-administration';

    public const array TYPES = [
        'Code' => 'int',
        'AddressLine1' => 'string',
        'AddressLine2' => 'string',
        'AddressLine3' => 'string',
        'ArchiveDate' => 'datetime',
        'BlockingStatus' => 'int',
        'BusinessTypeCode' => 'string',
        'BusinessTypeDescription' => 'string',
        'ChamberOfCommerceEstablishment' => 'string',
        'ChamberOfCommerceNumber' => 'string',
        'City' => 'string',
        'Class_01' => 'mixed',
        'Class_02' => 'mixed',
        'Class_03' => 'mixed',
        'Class_04' => 'mixed',
        'Class_05' => 'mixed',
        'CompanySizeCode' => 'string',
        'CompanySizeDescription' => 'string',
        'Country' => 'string',
        'Created' => 'datetime',
        'Creator' => 'guid',
        'CreatorFullName' => 'string',
        'Currency' => 'string',
        'Current' => 'bool',
        'Customer' => 'guid',
        'CustomerCode' => 'string',
        'CustomerName' => 'string',
        'DatevAccountantNumber' => 'string',
        'DatevClientNumber' => 'string',
        'Description' => 'string',
        'DivisionHRLinkUnlinkDate' => 'datetime',
        'DivisionMoveDate' => 'datetime',
        'Email' => 'string',
        'Fax' => 'string',
        'Hid' => 'int64',
        'IsDossierDivision' => 'bool',
        'IsHRDivision' => 'bool',
        'IsMainDivision' => 'bool',
        'IsPracticeDivision' => 'bool',
        'Legislation' => 'string',
        'Modified' => 'datetime',
        'Modifier' => 'guid',
        'ModifierFullName' => 'string',
        'OBNumber' => 'string',
        'Phone' => 'string',
        'Postcode' => 'string',
        'SbiCode' => 'string',
        'SbiDescription' => 'string',
        'SectorCode' => 'string',
        'SectorDescription' => 'string',
        'ShareCapital' => 'float',
        'SiretNumber' => 'string',
        'StartDate' => 'datetime',
        'State' => 'string',
        'Status' => 'int',
        'SubsectorCode' => 'string',
        'SubsectorDescription' => 'string',
        'TaxOfficeNumber' => 'string',
        'TaxReferenceNumber' => 'string',
        'TemplateCode' => 'string',
        'VATNumber' => 'string',
        'Website' => 'string',
    ];
}
