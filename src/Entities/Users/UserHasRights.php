<?php

declare(strict_types=1);

namespace Pdik\ExactOnline\Entities\Users;

use Pdik\ExactOnline\Entities\Entity;

/**
 * /api/v1/{division}/users/UserHasRights (GET)
 *
 * @see https://start.exactonline.nl/docs/HlpRestAPIResourcesDetails.aspx?name=UsersUserHasRights
 */
class UserHasRights extends Entity
{
    public const string PATH = 'users/UserHasRights';

    public const array METHODS = ['GET'];

    public const array KEY = [];

    public const ?string SCOPE = 'organization-administration';

    public const array TYPES = [];
}
