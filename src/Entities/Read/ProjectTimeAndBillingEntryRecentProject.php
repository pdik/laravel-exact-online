<?php

declare(strict_types=1);

namespace Pdik\ExactOnline\Entities\Read;

use Carbon\CarbonImmutable;
use Pdik\ExactOnline\Entities\Entity;

/**
 * /api/v1/{division}/read/project/TimeAndBillingEntryRecentProjects (GET)
 *
 * @see https://start.exactonline.nl/docs/HlpRestAPIResourcesDetails.aspx?name=ReadProjectTimeAndBillingEntryRecentProjects
 *
 * @property string|null $ProjectId The Id of the project that hours entries are entered
 * @property CarbonImmutable|null $DateLastUsed The datetime the hour entries have been entered on the project
 * @property string|null $ProjectCode The code of the project that the hour entries have been entered on
 * @property string|null $ProjectDescription The description of the project that the hour entries have been entered on
 */
class ProjectTimeAndBillingEntryRecentProject extends Entity
{
    public const string PATH = 'read/project/TimeAndBillingEntryRecentProjects';

    public const array METHODS = ['GET'];

    public const array KEY = ['ProjectId'];

    public const ?string SCOPE = 'projects-billing';

    public const array TYPES = [
        'ProjectId' => 'guid',
        'DateLastUsed' => 'datetime',
        'ProjectCode' => 'string',
        'ProjectDescription' => 'string',
    ];
}
