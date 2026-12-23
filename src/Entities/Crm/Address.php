<?php

declare(strict_types=1);

namespace Pdik\ExactOnline\Entities\Crm;

use Carbon\CarbonImmutable;
use Pdik\ExactOnline\Entities\Entity;

/**
 * /api/v1/{division}/crm/Addresses (GET, POST, PUT, DELETE)
 *
 * @see https://start.exactonline.nl/docs/HlpRestAPIResourcesDetails.aspx?name=CRMAddresses
 *
 * @property string|null $ID Primary key
 * @property string|null $Account Account linked to the address
 * @property bool|null $AccountIsSupplier Indicates if the account is a supplier
 * @property string|null $AccountName Name of the account
 * @property string|null $AddressLine1 First address line
 * @property string|null $AddressLine2 Second address line
 * @property string|null $AddressLine3 Third address line
 * @property string|null $City City
 * @property string|null $Contact Contact linked to Address
 * @property string|null $ContactName Contact name
 * @property string|null $Country Country code
 * @property string|null $CountryName Country name
 * @property CarbonImmutable|null $Created Creation date
 * @property string|null $Creator User ID of creator
 * @property string|null $CreatorFullName Name of creator
 * @property string|null $CustomField Custom field endpoint. Provided only for the Exact Online Premium users.
 * @property int|null $Division Division code
 * @property string|null $Fax Fax number
 * @property bool|null $FreeBoolField_01 Free boolean field 1
 * @property bool|null $FreeBoolField_02 Free boolean field 2
 * @property bool|null $FreeBoolField_03 Free boolean field 3
 * @property bool|null $FreeBoolField_04 Free boolean field 4
 * @property bool|null $FreeBoolField_05 Free boolean field 5
 * @property CarbonImmutable|null $FreeDateField_01 Free date field 1
 * @property CarbonImmutable|null $FreeDateField_02 Free date field 2
 * @property CarbonImmutable|null $FreeDateField_03 Free date field 3
 * @property CarbonImmutable|null $FreeDateField_04 Free date field 4
 * @property CarbonImmutable|null $FreeDateField_05 Free date field 5
 * @property float|null $FreeNumberField_01 Free number field 1
 * @property float|null $FreeNumberField_02 Free number field 2
 * @property float|null $FreeNumberField_03 Free number field 3
 * @property float|null $FreeNumberField_04 Free number field 4
 * @property float|null $FreeNumberField_05 Free number field 5
 * @property string|null $FreeTextField_01 Free text field 1
 * @property string|null $FreeTextField_02 Free text field 2
 * @property string|null $FreeTextField_03 Free text field 3
 * @property string|null $FreeTextField_04 Free text field 4
 * @property string|null $FreeTextField_05 Free text field 5
 * @property string|null $Mailbox Mailbox Take notes: The 'Mailbox' functionality required the Mailbox feature set in the licence.
 * @property bool|null $Main Indicates if the address is the main address for this type
 * @property CarbonImmutable|null $Modified Last modified date
 * @property string|null $Modifier User ID of modifier
 * @property string|null $ModifierFullName Name of modifier
 * @property string|null $NicNumber Last 5 digits of SIRET number which is an intern sequential number of 4 digits representing the identification of the localization of the of...
 * @property string|null $Notes Notes for an address
 * @property string|null $Phone Phone number
 * @property string|null $PhoneExtension Phone extension
 * @property string|null $Postcode Postcode
 * @property string|null $State State
 * @property string|null $StateDescription Name of the State
 * @property int|null $Type The type of address. Visit=1, Postal=2, Invoice=3, Delivery=4
 * @property string|null $Warehouse The warehouse linked to the address, if a warehouse is linked the account will be empty. Can only be filled for type=Delivery
 * @property string|null $WarehouseCode Code of the warehoude
 * @property string|null $WarehouseDescription Description of the warehouse
 */
class Address extends Entity
{
    public const string PATH = 'crm/Addresses';

    public const array METHODS = ['GET', 'POST', 'PUT', 'DELETE'];

    public const ?string SCOPE = 'crm-accounts';

    public const array TYPES = [
        'ID' => 'guid',
        'Account' => 'guid',
        'AccountIsSupplier' => 'bool',
        'AccountName' => 'string',
        'AddressLine1' => 'string',
        'AddressLine2' => 'string',
        'AddressLine3' => 'string',
        'City' => 'string',
        'Contact' => 'guid',
        'ContactName' => 'string',
        'Country' => 'string',
        'CountryName' => 'string',
        'Created' => 'datetime',
        'Creator' => 'guid',
        'CreatorFullName' => 'string',
        'CustomField' => 'string',
        'Division' => 'int',
        'Fax' => 'string',
        'FreeBoolField_01' => 'bool',
        'FreeBoolField_02' => 'bool',
        'FreeBoolField_03' => 'bool',
        'FreeBoolField_04' => 'bool',
        'FreeBoolField_05' => 'bool',
        'FreeDateField_01' => 'datetime',
        'FreeDateField_02' => 'datetime',
        'FreeDateField_03' => 'datetime',
        'FreeDateField_04' => 'datetime',
        'FreeDateField_05' => 'datetime',
        'FreeNumberField_01' => 'float',
        'FreeNumberField_02' => 'float',
        'FreeNumberField_03' => 'float',
        'FreeNumberField_04' => 'float',
        'FreeNumberField_05' => 'float',
        'FreeTextField_01' => 'string',
        'FreeTextField_02' => 'string',
        'FreeTextField_03' => 'string',
        'FreeTextField_04' => 'string',
        'FreeTextField_05' => 'string',
        'Mailbox' => 'string',
        'Main' => 'bool',
        'Modified' => 'datetime',
        'Modifier' => 'guid',
        'ModifierFullName' => 'string',
        'NicNumber' => 'string',
        'Notes' => 'string',
        'Phone' => 'string',
        'PhoneExtension' => 'string',
        'Postcode' => 'string',
        'State' => 'string',
        'StateDescription' => 'string',
        'Type' => 'int',
        'Warehouse' => 'guid',
        'WarehouseCode' => 'string',
        'WarehouseDescription' => 'string',
    ];

    public const array READ_ONLY = [
        'AccountIsSupplier',
        'AccountName',
        'ContactName',
        'CountryName',
        'Created',
        'Creator',
        'CreatorFullName',
        'CustomField',
        'Division',
        'Modified',
        'Modifier',
        'ModifierFullName',
        'StateDescription',
        'WarehouseCode',
        'WarehouseDescription',
    ];

    public const array CREATE_ONLY = [
        'ID',
    ];
}
