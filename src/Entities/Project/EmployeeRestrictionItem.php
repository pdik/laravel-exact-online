<?php

declare(strict_types=1);

namespace Pdik\ExactOnline\Entities\Project;

use Carbon\CarbonImmutable;
use Pdik\ExactOnline\Entities\Entity;

/**
 * /api/v1/{division}/project/EmployeeRestrictionItems (GET, POST, PUT, DELETE)
 *
 * @see https://start.exactonline.nl/docs/HlpRestAPIResourcesDetails.aspx?name=ProjectEmployeeRestrictionItems
 *
 * @property string|null $ID Primary key
 * @property CarbonImmutable|null $Created Date and time when the employee restriction was created
 * @property string|null $Creator ID of user that created the employee restriction
 * @property string|null $CreatorFullName Full name of user that created the employee restriction
 * @property int|null $Division Division of employee restriction
 * @property string|null $Employee ID of the employee that linked to the employee restriction
 * @property string|null $EmployeeFullName Full name in string of the employee
 * @property int|null $EmployeeHID Employee HID of the employee
 * @property string|null $Item ID of item that linked to the employee restriction
 * @property string|null $ItemCode Code of item
 * @property string|null $ItemDescription Description of item
 * @property int|null $ItemIsTime Indicates if the item is a time unit item
 * @property CarbonImmutable|null $Modified Last date when the employee restriction was modified
 * @property string|null $Modifier ID of user that modified the employee restriction
 * @property string|null $ModifierFullName Full name of user that modified the employee restriction
 */
class EmployeeRestrictionItem extends Entity
{
    public const string PATH = 'project/EmployeeRestrictionItems';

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
    ];

    public const array REQUIRED = [
        'Employee',
        'Item',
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
    ];

    public const array CREATE_ONLY = [
        'ID',
    ];
}
