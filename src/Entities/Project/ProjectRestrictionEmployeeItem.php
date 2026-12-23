<?php

declare(strict_types=1);

namespace Pdik\ExactOnline\Entities\Project;

use Carbon\CarbonImmutable;
use Pdik\ExactOnline\Entities\Entity;

/**
 * /api/v1/{division}/project/ProjectRestrictionEmployeeItems (GET, POST, PUT, DELETE)
 *
 * @see https://start.exactonline.nl/docs/HlpRestAPIResourcesDetails.aspx?name=ProjectProjectRestrictionEmployeeItems
 *
 * @property string|null $ID Primary key
 * @property CarbonImmutable|null $Created Date and time when the project restriction was created
 * @property string|null $Creator ID of user that created the project restriction
 * @property string|null $CreatorFullName Full name of user that created the project restriction
 * @property int|null $Division Division of project and project restriction
 * @property string|null $Employee The guid ID of the employee restricted to the project for hour entry
 * @property string|null $EmployeeFullName The full name in string of the employee restricted to the project for hour entry
 * @property int|null $EmployeeHID The HID of the employee restricted to the project for hour entry
 * @property string|null $Item ID of item that linked to the project restriction
 * @property string|null $ItemCode Code of item that linked to the project restriction
 * @property string|null $ItemDescription Description of item that linked to the project restriction
 * @property int|null $ItemIsTime Indicates if the item is a time unit item
 * @property CarbonImmutable|null $Modified Last date when the project restriction was modified
 * @property string|null $Modifier ID of user that modified the project restriction
 * @property string|null $ModifierFullName Full name of user that modified the project restriction
 * @property string|null $Project Project ID that the restriction is referenced to
 * @property string|null $ProjectCode Project code that the restriction is referenced to
 * @property string|null $ProjectDescription Project description that the restriction is referenced to
 */
class ProjectRestrictionEmployeeItem extends Entity
{
    public const string PATH = 'project/ProjectRestrictionEmployeeItems';

    public const array METHODS = ['GET', 'POST', 'PUT', 'DELETE'];

    public const ?string SCOPE = 'projects-projects';

    public const array TYPES = [
        'ID' => 'guid',
        'Created' => 'datetime',
        'Creator' => 'guid',
        'CreatorFullName' => 'string',
        'Division' => 'int',
        'Employee' => 'guid',
        'EmployeeFullName' => 'string',
        'EmployeeHID' => 'int',
        'Item' => 'guid',
        'ItemCode' => 'string',
        'ItemDescription' => 'string',
        'ItemIsTime' => 'int',
        'Modified' => 'datetime',
        'Modifier' => 'guid',
        'ModifierFullName' => 'string',
        'Project' => 'guid',
        'ProjectCode' => 'string',
        'ProjectDescription' => 'string',
    ];

    public const array REQUIRED = [
        'Employee',
        'Item',
        'Project',
    ];

    public const array READ_ONLY = [
        'Created',
        'Creator',
        'CreatorFullName',
        'Division',
        'EmployeeFullName',
        'EmployeeHID',
        'ItemCode',
        'ItemDescription',
        'ItemIsTime',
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
