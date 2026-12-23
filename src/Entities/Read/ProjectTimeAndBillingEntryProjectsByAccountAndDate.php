<?php

declare(strict_types=1);

namespace Pdik\ExactOnline\Entities\Read;

use Pdik\ExactOnline\Entities\Entity;

/**
 * /api/v1/{division}/read/project/TimeAndBillingEntryProjectsByAccountAndDate (GET)
 *
 * @see https://start.exactonline.nl/docs/HlpRestAPIResourcesDetails.aspx?name=ReadProjectTimeAndBillingEntryProjectsByAccountAndDate
 *
 * @property string|null $ProjectId GUID id of the project
 * @property string|null $ProjectCode Code of the project
 * @property string|null $ProjectDescription Description of the project
 */
class ProjectTimeAndBillingEntryProjectsByAccountAndDate extends Entity
{
    public const string PATH = 'read/project/TimeAndBillingEntryProjectsByAccountAndDate';

    public const array METHODS = ['GET'];

    public const array KEY = ['ProjectId'];

    public const ?string SCOPE = 'projects-billing';

    public const array TYPES = [
        'ProjectId' => 'guid',
        'ProjectCode' => 'string',
        'ProjectDescription' => 'string',
    ];
}
