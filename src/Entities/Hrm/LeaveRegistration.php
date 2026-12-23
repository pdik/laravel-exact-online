<?php

declare(strict_types=1);

namespace Pdik\ExactOnline\Entities\Hrm;

use Carbon\CarbonImmutable;
use Pdik\ExactOnline\Entities\Entity;

/**
 * /api/v1/{division}/hrm/LeaveRegistrations (GET)
 *
 * @see https://start.exactonline.nl/docs/HlpRestAPIResourcesDetails.aspx?name=HRMLeaveRegistrations
 *
 * @property string|null $ID Primary key
 * @property CarbonImmutable|null $Created Creation date
 * @property string|null $Creator User ID of creator
 * @property string|null $CreatorFullName Name of creator
 * @property string|null $Description Description of leave
 * @property int|null $Division Division code
 * @property string|null $Employee Employee linked to the leave registration
 * @property string|null $EmployeeFullName Employee full name
 * @property int|null $EmployeeHID Numeric ID of the employee
 * @property CarbonImmutable|null $EndDate End date of leave
 * @property CarbonImmutable|null $EndTime End time on the last day of leave stored as DateTime, and the date should be ignored
 * @property float|null $Hours Total number of leave hours
 * @property float|null $HoursFirstDay Hours of leave on the first day
 * @property float|null $HoursLastDay Hours of leave on the last day
 * @property string|null $LeaveType Type of leave
 * @property string|null $LeaveTypeCode Code for type of leave
 * @property string|null $LeaveTypeDescription Description for type of leave
 * @property CarbonImmutable|null $Modified Last modified date
 * @property string|null $Modifier User ID of modifier
 * @property string|null $ModifierFullName Name of modifier
 * @property string|null $Notes Extra information for leave
 * @property CarbonImmutable|null $StartDate Start date of leave
 * @property CarbonImmutable|null $StartTime Start time on the first day of leave stored as DateTime, and the date should be ignored
 * @property int|null $Status Status of leave, 1 = Submitted, 2 = Approved, 3 = Rejected
 */
class LeaveRegistration extends Entity
{
    public const string PATH = 'hrm/LeaveRegistrations';

    public const array METHODS = ['GET'];

    public const ?string SCOPE = 'hrm-employees';

    public const array TYPES = [
        'ID' => 'guid',
        'Created' => 'datetime',
        'Creator' => 'guid',
        'CreatorFullName' => 'string',
        'Description' => 'string',
        'Division' => 'int',
        'Employee' => 'guid',
        'EmployeeFullName' => 'string',
        'EmployeeHID' => 'int',
        'EndDate' => 'datetime',
        'EndTime' => 'datetime',
        'Hours' => 'float',
        'HoursFirstDay' => 'float',
        'HoursLastDay' => 'float',
        'LeaveType' => 'guid',
        'LeaveTypeCode' => 'string',
        'LeaveTypeDescription' => 'string',
        'Modified' => 'datetime',
        'Modifier' => 'guid',
        'ModifierFullName' => 'string',
        'Notes' => 'string',
        'StartDate' => 'datetime',
        'StartTime' => 'datetime',
        'Status' => 'int',
    ];
}
