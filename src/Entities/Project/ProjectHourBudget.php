<?php

declare(strict_types=1);

namespace Pdik\ExactOnline\Entities\Project;

use Carbon\CarbonImmutable;
use Pdik\ExactOnline\Entities\Entity;

/**
 * /api/v1/{division}/project/ProjectHourBudgets (GET, POST, PUT, DELETE)
 *
 * @see https://start.exactonline.nl/docs/HlpRestAPIResourcesDetails.aspx?name=ProjectProjectHourBudgets
 *
 * @property string|null $ID Primary key
 * @property float|null $Budget Number of hours to be budgeted to a project
 * @property CarbonImmutable|null $Created Date and time when the project hour budget was created
 * @property string|null $Creator ID of user that created the project hour budget
 * @property string|null $CreatorFullName Full name of user that created the project hour budget
 * @property int|null $Division Division number
 * @property string|null $Item ID of hour type of budget
 * @property string|null $ItemCode Code of hour type
 * @property string|null $ItemDescription Description of hour type
 * @property CarbonImmutable|null $Modified Last modified date of project hour budget
 * @property string|null $Modifier ID of last user that modified the project hour budget
 * @property string|null $ModifierFullName Full name of last user that modified the project hour budget
 * @property string|null $Project Project ID that the budgeted hours is referenced to
 * @property string|null $ProjectCode Project code that the budgeted hours is referenced to
 * @property string|null $ProjectDescription Project description that the budgeted hours is referenced to
 */
class ProjectHourBudget extends Entity
{
    public const string PATH = 'project/ProjectHourBudgets';

    public const array METHODS = ['GET', 'POST', 'PUT', 'DELETE'];

    public const ?string SCOPE = 'projects-projects';

    public const array TYPES = [
        'ID' => 'guid',
        'Budget' => 'float',
        'Created' => 'datetime',
        'Creator' => 'guid',
        'CreatorFullName' => 'string',
        'Division' => 'int',
        'Item' => 'guid',
        'ItemCode' => 'string',
        'ItemDescription' => 'string',
        'Modified' => 'datetime',
        'Modifier' => 'guid',
        'ModifierFullName' => 'string',
        'Project' => 'guid',
        'ProjectCode' => 'string',
        'ProjectDescription' => 'string',
    ];

    public const array REQUIRED = [
        'Budget',
        'Item',
        'Project',
    ];

    public const array READ_ONLY = [
        'Created',
        'Creator',
        'CreatorFullName',
        'Division',
        'ItemCode',
        'ItemDescription',
        'Modified',
        'Modifier',
        'ModifierFullName',
        'ProjectCode',
        'ProjectDescription',
    ];

    public const array CREATE_ONLY = [
        'ID',
    ];
}
