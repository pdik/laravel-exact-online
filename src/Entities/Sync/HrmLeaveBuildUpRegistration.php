<?php

declare(strict_types=1);

namespace Pdik\ExactOnline\Entities\Sync;

use Carbon\CarbonImmutable;
use Pdik\ExactOnline\Entities\Entity;

/**
 * /api/v1/{division}/sync/HRM/LeaveBuildUpRegistrations (GET)
 *
 * @see https://start.exactonline.nl/docs/HlpRestAPIResourcesDetails.aspx?name=SyncHRMLeaveBuildUpRegistrations
 *
 * @property int|null $Timestamp Timestamp
 * @property CarbonImmutable|null $Created Creation date
 * @property string|null $Creator User ID of creator
 * @property string|null $CreatorFullName Name of creator
 * @property CarbonImmutable|null $Date Date of leave build up
 * @property string|null $Description Description of leave build up
 * @property int|null $Division Division code
 * @property string|null $Employee Employee linked to the leave build up
 * @property string|null $EmployeeFullName Employee full name
 * @property int|null $EmployeeHID Numeric ID of the employee
 * @property float|null $Hours Total number of leave build up hours
 * @property string|null $ID Primary key
 * @property string|null $LeaveType Type of leave
 * @property string|null $LeaveTypeCode Code for type of leave
 * @property string|null $LeaveTypeDescription Description for type of leave
 * @property CarbonImmutable|null $Modified Last modified date
 * @property string|null $Modifier User ID of modifier
 * @property string|null $ModifierFullName Name of modifier
 * @property string|null $Notes Extra information for leave build up
 * @property int|null $Status Status of leave build up, 1 = Submitted, 2 = Approved, 3 = Rejected
 */
class HrmLeaveBuildUpRegistration extends Entity
{
    public const string PATH = 'sync/HRM/LeaveBuildUpRegistrations';

    public const array METHODS = ['GET'];

    public const array KEY = ['Timestamp'];

    public const ?string SCOPE = 'hrm-employees';

    public const array TYPES = [
        'Timestamp' => 'int64',
        'Created' => 'datetime',
        'Creator' => 'guid',
        'CreatorFullName' => 'string',
        'Date' => 'datetime',
        'Description' => 'string',
        'Division' => 'int',
        'Employee' => 'guid',
        'EmployeeFullName' => 'string',
        'EmployeeHID' => 'int',
        'Hours' => 'float',
        'ID' => 'guid',
        'LeaveType' => 'guid',
        'LeaveTypeCode' => 'string',
        'LeaveTypeDescription' => 'string',
        'Modified' => 'datetime',
        'Modifier' => 'guid',
        'ModifierFullName' => 'string',
        'Notes' => 'string',
        'Status' => 'int',
    ];
}
