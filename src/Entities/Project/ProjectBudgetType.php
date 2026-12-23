<?php

declare(strict_types=1);

namespace Pdik\ExactOnline\Entities\Project;

use Pdik\ExactOnline\Entities\Entity;

/**
 * /api/v1/{division}/project/ProjectBudgetTypes (GET)
 *
 * @see https://start.exactonline.nl/docs/HlpRestAPIResourcesDetails.aspx?name=ProjectProjectBudgetTypes
 *
 * @property int|null $ID Primary key
 * @property string|null $Description Description
 */
class ProjectBudgetType extends Entity
{
    public const string PATH = 'project/ProjectBudgetTypes';

    public const array METHODS = ['GET'];

    public const ?string SCOPE = 'projects-projects';

    public const array TYPES = [
        'ID' => 'int',
        'Description' => 'string',
    ];
}
