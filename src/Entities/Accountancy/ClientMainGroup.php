<?php

declare(strict_types=1);

namespace Pdik\ExactOnline\Entities\Accountancy;

use Pdik\ExactOnline\Entities\Entity;

/**
 * /api/v1/{division}/accountancy/ClientMainGroups (GET)
 *
 * @see https://start.exactonline.nl/docs/HlpRestAPIResourcesDetails.aspx?name=AccountancyClientMainGroups
 *
 * @property string|null $ID ID of the client main group
 * @property string|null $Code Code of the client main group
 * @property string|null $Description Description of the client main group
 */
class ClientMainGroup extends Entity
{
    public const string PATH = 'accountancy/ClientMainGroups';

    public const array METHODS = ['GET'];

    public const ?string SCOPE = 'accountancy-practicemanagement';

    public const array TYPES = [
        'ID' => 'guid',
        'Code' => 'string',
        'Description' => 'string',
    ];
}
