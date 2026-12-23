<?php

declare(strict_types=1);

namespace Pdik\ExactOnline\Entities\Read;

use Pdik\ExactOnline\Entities\Entity;

/**
 * /api/v1/{division}/read/project/TimeAndBillingAccountDetailsByID (GET)
 *
 * @see https://start.exactonline.nl/docs/HlpRestAPIResourcesDetails.aspx?name=ReadProjectTimeAndBillingAccountDetailsByID
 *
 * @property string|null $ID Primary key
 * @property string|null $Name Name
 */
class ProjectTimeAndBillingAccountDetailsByID extends Entity
{
    public const string PATH = 'read/project/TimeAndBillingAccountDetailsByID';

    public const array METHODS = ['GET'];

    public const ?string SCOPE = 'projects-billing';

    public const array TYPES = [
        'ID' => 'guid',
        'Name' => 'string',
    ];
}
