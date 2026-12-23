<?php

declare(strict_types=1);

namespace Pdik\ExactOnline\Entities\Project;

use Carbon\CarbonImmutable;
use Pdik\ExactOnline\Entities\Entity;

/**
 * /api/v1/{division}/project/ProjectAccountMutations (GET, POST, PUT, DELETE)
 *
 * @see https://start.exactonline.nl/docs/HlpRestAPIResourcesDetails.aspx?name=ProjectProjectAccountMutations
 *
 * @property string|null $ID Primary key
 * @property string|null $Account The account that is involved in project account mutation
 * @property string|null $AccountCode Account code that is involved in project account mutation
 * @property string|null $AccountName Name of Account that is involved in project account mutation
 * @property CarbonImmutable|null $Created The date and time when the project account mutation was created
 * @property string|null $Creator The guid ID of the user that created the project account mutation
 * @property string|null $CreatorFullName The full name of the user that created the project account mutation
 * @property int|null $Division The division of the project and account mutation
 * @property string|null $DivisionName Name of Division
 * @property CarbonImmutable|null $EndDate End date of the project account mutation
 * @property CarbonImmutable|null $Modified The date when the project account mutation was modified
 * @property string|null $Modifier The guid ID of the user that modified the project account mutation
 * @property string|null $ModifierFullName The full name of the user that modified the project account mutation
 * @property string|null $Notes For additional information about project account mutations
 * @property string|null $Project The project that is involved in project account mutation
 * @property string|null $ProjectCode Project code that is involved in project account mutation
 * @property string|null $ProjectDescription Project description that is involved in project account mutation
 * @property CarbonImmutable|null $StartDate Start date of a project account mutation
 */
class ProjectAccountMutation extends Entity
{
    public const string PATH = 'project/ProjectAccountMutations';

    public const array METHODS = ['GET', 'POST', 'PUT', 'DELETE'];

    public const ?string SCOPE = 'projects-projects';

    public const array TYPES = [
        'ID' => 'guid',
        'Account' => 'guid',
        'AccountCode' => 'string',
        'AccountName' => 'string',
        'Created' => 'datetime',
        'Creator' => 'guid',
        'CreatorFullName' => 'string',
        'Division' => 'int',
        'DivisionName' => 'string',
        'EndDate' => 'datetime',
        'Modified' => 'datetime',
        'Modifier' => 'guid',
        'ModifierFullName' => 'string',
        'Notes' => 'string',
        'Project' => 'guid',
        'ProjectCode' => 'string',
        'ProjectDescription' => 'string',
        'StartDate' => 'datetime',
    ];

    public const array REQUIRED = [
        'Account',
        'Project',
        'StartDate',
    ];

    public const array READ_ONLY = [
        'AccountCode',
        'AccountName',
        'Created',
        'Creator',
        'CreatorFullName',
        'Division',
        'DivisionName',
        'EndDate',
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
