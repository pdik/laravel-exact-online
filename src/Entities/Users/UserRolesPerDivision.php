<?php

declare(strict_types=1);

namespace Pdik\ExactOnline\Entities\Users;

use Carbon\CarbonImmutable;
use Pdik\ExactOnline\Entities\Entity;

/**
 * /api/v1/{division}/users/UserRolesPerDivision (GET)
 *
 * @see https://start.exactonline.nl/docs/HlpRestAPIResourcesDetails.aspx?name=UsersUserRolesPerDivision
 *
 * @property string|null $ID Primary key
 * @property CarbonImmutable|null $Created Creation date
 * @property string|null $Creator User ID of the creator
 * @property string|null $CreatorFullName Name of the creator
 * @property string|null $Description Description
 * @property int|null $Division Division code
 * @property CarbonImmutable|null $EndDate Indicates the date and time when te role becomes inactive for the user
 * @property CarbonImmutable|null $Modified Last modified date
 * @property string|null $Modifier User ID of the last modifier
 * @property string|null $ModifierFullName Name of the last modifier
 * @property int|null $Role The role that the user is linked to
 * @property int|null $RoleLevel Rolelevel sets the level on which a role for a user is active. This can be: 1 = Database, 2 = Customer, 3 = Division, 100 = Transferred to a...
 * @property CarbonImmutable|null $StartDate Indicates the date when the role becomes active for the user
 * @property string|null $UserID The user that is linked to the role
 */
class UserRolesPerDivision extends Entity
{
    public const string PATH = 'users/UserRolesPerDivision';

    public const array METHODS = ['GET'];

    public const ?string SCOPE = 'organization-administration';

    public const array TYPES = [
        'ID' => 'guid',
        'Created' => 'datetime',
        'Creator' => 'guid',
        'CreatorFullName' => 'string',
        'Description' => 'string',
        'Division' => 'int',
        'EndDate' => 'datetime',
        'Modified' => 'datetime',
        'Modifier' => 'guid',
        'ModifierFullName' => 'string',
        'Role' => 'int',
        'RoleLevel' => 'int',
        'StartDate' => 'datetime',
        'UserID' => 'guid',
    ];
}
