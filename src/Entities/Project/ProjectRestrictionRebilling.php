<?php

declare(strict_types=1);

namespace Pdik\ExactOnline\Entities\Project;

use Carbon\CarbonImmutable;
use Pdik\ExactOnline\Entities\Entity;

/**
 * /api/v1/{division}/project/ProjectRestrictionRebillings (GET, POST, PUT, DELETE)
 *
 * @see https://start.exactonline.nl/docs/HlpRestAPIResourcesDetails.aspx?name=ProjectProjectRestrictionRebillings
 *
 * @property string|null $ID Primary key
 * @property string|null $CostTypeRebill Cost type reference
 * @property string|null $CostTypeRebillCode Cost type code
 * @property string|null $CostTypeRebillDescription Cost type description
 * @property CarbonImmutable|null $Created Date and time when the project restriction was created
 * @property string|null $Creator ID of user that created the project restriction
 * @property string|null $CreatorFullName Full name of user that created the project restriction
 * @property int|null $Division Division of project and project restriction
 * @property CarbonImmutable|null $Modified Last date when the project restriction was modified
 * @property string|null $Modifier ID of user that modified the project restriction
 * @property string|null $ModifierFullName Full name of user that modified the project restriction
 * @property string|null $Project Project ID that the restriction is referenced to
 * @property string|null $ProjectCode Project code that the restriction is referenced to
 * @property string|null $ProjectDescription Project description that the restriction is referenced to
 */
class ProjectRestrictionRebilling extends Entity
{
    public const string PATH = 'project/ProjectRestrictionRebillings';

    public const array METHODS = ['GET', 'POST', 'PUT', 'DELETE'];

    public const ?string SCOPE = 'projects-billing';

    public const array TYPES = [
        'ID' => 'guid',
        'CostTypeRebill' => 'guid',
        'CostTypeRebillCode' => 'string',
        'CostTypeRebillDescription' => 'string',
        'Created' => 'datetime',
        'Creator' => 'guid',
        'CreatorFullName' => 'string',
        'Division' => 'int',
        'Modified' => 'datetime',
        'Modifier' => 'guid',
        'ModifierFullName' => 'string',
        'Project' => 'guid',
        'ProjectCode' => 'string',
        'ProjectDescription' => 'string',
    ];

    public const array REQUIRED = [
        'CostTypeRebill',
        'Project',
    ];

    public const array READ_ONLY = [
        'CostTypeRebillCode',
        'CostTypeRebillDescription',
        'Created',
        'Creator',
        'CreatorFullName',
        'Division',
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
