<?php

declare(strict_types=1);

namespace Pdik\ExactOnline\Entities\Hrm;

use Carbon\CarbonImmutable;
use Pdik\ExactOnline\Entities\Entity;

/**
 * /api/v1/{division}/hrm/Divisions (GET)
 *
 * @see https://start.exactonline.nl/docs/HlpRestAPIResourcesDetails.aspx?name=HRMDivisions
 *
 * @property int|null $Code Primary key
 * @property CarbonImmutable|null $ArchiveDate Date on which the division is archived
 * @property int|null $BlockingStatus Values: 0 = Not blocked, 1 = Backup/restore, 2 = Conversion busy, 3 = Conversion shadow, 4 = Conversion waiting, 5 = Copy data waiting, 6 =...
 * @property list<DivisionClass>|null $Class_01 First division classification. User should have access rights to view division classifications.
 * @property list<DivisionClass>|null $Class_02 Second division classification. User should have access rights to view division classifications.
 * @property list<DivisionClass>|null $Class_03 Third division classification. User should have access rights to view division classifications.
 * @property list<DivisionClass>|null $Class_04 Fourth division classification. User should have access rights to view division classifications.
 * @property list<DivisionClass>|null $Class_05 Fifth division classification. User should have access rights to view division classifications.
 * @property string|null $Country Country of the division. Is used for determination of legislation
 * @property string|null $CountryDescription Description of Country
 * @property CarbonImmutable|null $Created Creation date
 * @property string|null $Creator User ID of creator
 * @property string|null $CreatorFullName Name of the creator
 * @property string|null $Currency Default currency of the division
 * @property string|null $CurrencyDescription Description of Currency
 * @property string|null $Customer Owner account of the division
 * @property string|null $CustomerCode Owner account code of the division
 * @property string|null $CustomerName Owner account name of the division
 * @property string|null $Description Description
 * @property int|null $HID Number that customers give to the division
 * @property bool|null $Main True for the main (hosting) division
 * @property CarbonImmutable|null $Modified Last modified date
 * @property string|null $Modifier User ID of modifier
 * @property string|null $ModifierFullName Name of the last modifier
 * @property string|null $OBNumber The soletrader VAT number used for offical returns to tax authority
 * @property string|null $SiretNumber Siret Number of the division (France)
 * @property CarbonImmutable|null $StartDate Date on which the division becomes active
 * @property int|null $Status Regular administrations will have status 0. Currently, the only other possibility is 'archived' (1), which means the administration is not a...
 * @property string|null $TaxOfficeNumber Number of your local tax authority (Germany)
 * @property string|null $TaxReferenceNumber Local tax reference number (Germany)
 * @property string|null $TemplateCode Division template code
 * @property string|null $VATNumber VAT number
 * @property string|null $Website Customer value, hyperlink to external website
 */
class Division extends Entity
{
    public const string PATH = 'hrm/Divisions';

    public const array METHODS = ['GET'];

    public const array KEY = ['Code'];

    public const ?string SCOPE = '-';

    public const array TYPES = [
        'Code' => 'int',
        'ArchiveDate' => 'datetime',
        'BlockingStatus' => 'int',
        'Country' => 'string',
        'CountryDescription' => 'string',
        'Created' => 'datetime',
        'Creator' => 'guid',
        'CreatorFullName' => 'string',
        'Currency' => 'string',
        'CurrencyDescription' => 'string',
        'Customer' => 'guid',
        'CustomerCode' => 'string',
        'CustomerName' => 'string',
        'Description' => 'string',
        'HID' => 'int64',
        'Main' => 'bool',
        'Modified' => 'datetime',
        'Modifier' => 'guid',
        'ModifierFullName' => 'string',
        'OBNumber' => 'string',
        'SiretNumber' => 'string',
        'StartDate' => 'datetime',
        'Status' => 'int',
        'TaxOfficeNumber' => 'string',
        'TaxReferenceNumber' => 'string',
        'TemplateCode' => 'string',
        'VATNumber' => 'string',
        'Website' => 'string',
    ];

    public const array RELATIONS = [
        'Class_01' => DivisionClass::class,
        'Class_02' => DivisionClass::class,
        'Class_03' => DivisionClass::class,
        'Class_04' => DivisionClass::class,
        'Class_05' => DivisionClass::class,
    ];
}
