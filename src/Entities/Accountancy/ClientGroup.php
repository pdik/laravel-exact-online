<?php

declare(strict_types=1);

namespace Pdik\ExactOnline\Entities\Accountancy;

use Pdik\ExactOnline\Entities\Entity;

/**
 * /api/v1/{division}/accountancy/ClientGroups (GET)
 *
 * @see https://start.exactonline.nl/docs/HlpRestAPIResourcesDetails.aspx?name=AccountancyClientGroups
 *
 * @property string|null $ID ID of the client group
 * @property string|null $ClientMainGroupID ID of the client main group
 * @property string|null $Code Code of the client group
 * @property string|null $Description Description of the client group
 */
class ClientGroup extends Entity
{
    public const string PATH = 'accountancy/ClientGroups';

    public const array METHODS = ['GET'];

    public const ?string SCOPE = 'accountancy-practicemanagement';

    public const array TYPES = [
        'ID' => 'guid',
        'ClientMainGroupID' => 'guid',
        'Code' => 'string',
        'Description' => 'string',
    ];
}
