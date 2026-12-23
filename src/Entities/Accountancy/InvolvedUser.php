<?php

declare(strict_types=1);

namespace Pdik\ExactOnline\Entities\Accountancy;

use Carbon\CarbonImmutable;
use Pdik\ExactOnline\Entities\Entity;

/**
 * /api/v1/{division}/accountancy/InvolvedUsers (GET, POST, PUT, DELETE)
 *
 * @see https://start.exactonline.nl/docs/HlpRestAPIResourcesDetails.aspx?name=AccountancyInvolvedUsers
 *
 * @property string|null $ID Primary key
 * @property string|null $Account ID of the account the user is involved with
 * @property string|null $AccountCity City of the account
 * @property string|null $AccountCode Code of the account
 * @property bool|null $AccountIsSupplier Supplier flag of the account
 * @property string|null $AccountLogoThumbnailUrl Logo thumbnail url of the account
 * @property string|null $AccountName Name of the account
 * @property string|null $AccountStatus Status of the account
 * @property CarbonImmutable|null $Created Creation date
 * @property string|null $Creator User ID of creator
 * @property string|null $CreatorFullName Name of creator
 * @property int|null $Division Division code
 * @property string|null $InvolvedUserRole ID of the user role
 * @property string|null $InvolvedUserRoleDescription Description of the user role
 * @property bool|null $IsMainContact Main contact flag of the involved user
 * @property CarbonImmutable|null $Modified Last modified date
 * @property string|null $Modifier User ID of modifier
 * @property string|null $ModifierFullName Name of modifier
 * @property string|null $PersonEmail Email of a person
 * @property string|null $PersonPhone Phone of a person
 * @property string|null $PersonPhoneExtension Phone extension of a person
 * @property string|null $PersonPictureThumbnailUrl Picture thumbnail url of a person
 * @property string|null $User ID of the involved user
 * @property string|null $UserFullName User name of creator
 */
class InvolvedUser extends Entity
{
    public const string PATH = 'accountancy/InvolvedUsers';

    public const array METHODS = ['GET', 'POST', 'PUT', 'DELETE'];

    public const ?string SCOPE = 'accountancy-practicemanagement';

    public const array TYPES = [
        'ID' => 'guid',
        'Account' => 'guid',
        'AccountCity' => 'string',
        'AccountCode' => 'string',
        'AccountIsSupplier' => 'bool',
        'AccountLogoThumbnailUrl' => 'string',
        'AccountName' => 'string',
        'AccountStatus' => 'string',
        'Created' => 'datetime',
        'Creator' => 'guid',
        'CreatorFullName' => 'string',
        'Division' => 'int',
        'InvolvedUserRole' => 'guid',
        'InvolvedUserRoleDescription' => 'string',
        'IsMainContact' => 'bool',
        'Modified' => 'datetime',
        'Modifier' => 'guid',
        'ModifierFullName' => 'string',
        'PersonEmail' => 'string',
        'PersonPhone' => 'string',
        'PersonPhoneExtension' => 'string',
        'PersonPictureThumbnailUrl' => 'string',
        'User' => 'guid',
        'UserFullName' => 'string',
    ];

    public const array READ_ONLY = [
        'AccountCode',
        'AccountIsSupplier',
        'AccountLogoThumbnailUrl',
        'AccountName',
        'AccountStatus',
        'Created',
        'Creator',
        'CreatorFullName',
        'Division',
        'InvolvedUserRoleDescription',
        'Modified',
        'Modifier',
        'ModifierFullName',
        'PersonEmail',
        'PersonPhone',
        'PersonPhoneExtension',
        'PersonPictureThumbnailUrl',
        'UserFullName',
    ];

    public const array CREATE_ONLY = [
        'ID',
    ];
}
