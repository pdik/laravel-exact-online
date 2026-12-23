<?php

declare(strict_types=1);

namespace Pdik\ExactOnline\Entities\Read;

use Pdik\ExactOnline\Entities\Entity;

/**
 * /api/v1/{division}/read/project/TimeAndBillingAccountDetails (GET)
 *
 * @see https://start.exactonline.nl/docs/HlpRestAPIResourcesDetails.aspx?name=ReadProjectTimeAndBillingAccountDetails
 *
 * @property string|null $ID Primary key
 * @property string|null $Name Name
 */
class ProjectTimeAndBillingAccountDetail extends Entity
{
    public const string PATH = 'read/project/TimeAndBillingAccountDetails';

    public const array METHODS = ['GET'];

    public const ?string SCOPE = 'projects-billing';

    public const array TYPES = [
        'ID' => 'guid',
        'Name' => 'string',
    ];
}
