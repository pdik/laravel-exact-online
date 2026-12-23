<?php

declare(strict_types=1);

namespace Pdik\ExactOnline\Entities\Read;

use Carbon\CarbonImmutable;
use Pdik\ExactOnline\Entities\Entity;

/**
 * /api/v1/{division}/read/project/CostEntryRecentProjects (GET)
 *
 * @see https://start.exactonline.nl/docs/HlpRestAPIResourcesDetails.aspx?name=ReadProjectCostEntryRecentProjects
 *
 * @property string|null $ProjectId The Id of the project that hours entries are entered
 * @property CarbonImmutable|null $DateLastUsed The datetime the hour entries have been entered on the project
 * @property string|null $ProjectCode The code of the project that the hour entries have been entered on
 * @property string|null $ProjectDescription The description of the project that the hour entries have been entered on
 */
class ProjectCostEntryRecentProject extends Entity
{
    public const string PATH = 'read/project/CostEntryRecentProjects';

    public const array METHODS = ['GET'];

    public const array KEY = ['ProjectId'];

    public const ?string SCOPE = 'projects-projects';

    public const array TYPES = [
        'ProjectId' => 'guid',
        'DateLastUsed' => 'datetime',
        'ProjectCode' => 'string',
        'ProjectDescription' => 'string',
    ];
}
