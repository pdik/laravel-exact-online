<?php

declare(strict_types=1);

namespace Pdik\ExactOnline\Entities\Read;

use Pdik\ExactOnline\Entities\Entity;

/**
 * /api/v1/{division}/read/project/TimeAndBillingEntryProjectsByDate (GET)
 *
 * @see https://start.exactonline.nl/docs/HlpRestAPIResourcesDetails.aspx?name=ReadProjectTimeAndBillingEntryProjectsByDate
 *
 * @property string|null $ProjectId GUID id of the project
 * @property string|null $ProjectCode Code of the project
 * @property string|null $ProjectDescription Description of the project
 */
class ProjectTimeAndBillingEntryProjectsByDate extends Entity
{
    public const string PATH = 'read/project/TimeAndBillingEntryProjectsByDate';

    public const array METHODS = ['GET'];

    public const array KEY = ['ProjectId'];

    public const ?string SCOPE = 'projects-billing';

    public const array TYPES = [
        'ProjectId' => 'guid',
        'ProjectCode' => 'string',
        'ProjectDescription' => 'string',
    ];
}
