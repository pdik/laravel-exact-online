<?php

declare(strict_types=1);

namespace Pdik\ExactOnline\Entities\Hrm;

use Carbon\CarbonImmutable;
use Pdik\ExactOnline\Entities\Entity;

/**
 * /api/v1/{division}/hrm/Schedules (GET)
 *
 * @see https://start.exactonline.nl/docs/HlpRestAPIResourcesDetails.aspx?name=HRMSchedules
 *
 * @property string|null $ID Primary key
 * @property int|null $Active Obsolete
 * @property float|null $AverageHours Average hours per week in a schedule Please be aware this property is mandatory if you use ScheduleType 1 or 2. For Time and Billing basic c...
 * @property float|null $BillabilityTarget Billability target
 * @property string|null $Code Schedule code
 * @property CarbonImmutable|null $Created Creation date
 * @property string|null $Creator ID of creator
 * @property string|null $CreatorFullName Name of the creator
 * @property float|null $Days Average days per week in the schedule For Time and Billing basic company, when creating a new schedule, the value is set to 0. When schedule...
 * @property string|null $Description Description of the schedule
 * @property int|null $Division Division code
 * @property string|null $Employee Employee ID of the schedule
 * @property string|null $EmployeeFullName Employee full name of the schedule
 * @property string|null $Employment Employment ID for schedule
 * @property string|null $EmploymentCLA Employment CLA ID of the schedule
 * @property int|null $EmploymentHID Obsolete
 * @property int|null $EmploymentNumber Employment number
 * @property CarbonImmutable|null $EndDate End date of the schedule
 * @property float|null $Hours Number of hours per week in a CLA for which the schedule is built
 * @property float|null $LeaveHoursCompensation Number of hours which are built up each week for later leave For Time and Billing basic company, the value is set to 0.
 * @property int|null $Main Indication if the schedule is a main schedule for a CLA. 1 = Yes, 0 = No
 * @property CarbonImmutable|null $Modified Last modified date
 * @property string|null $Modifier ID of modifier
 * @property string|null $ModifierFullName Name of the modifier
 * @property float|null $PaymentParttimeFactor Part-time factor for payroll calculation. Value between 0 and 1
 * @property mixed $ScheduleEntries The collection of schedule entries
 * @property int|null $ScheduleType Type of schedule. 1 = Hours and average days, 2 = Hours and specific days, 3 = Hours per day, 4 = Time frames per day 1 - Hours and average...
 * @property string|null $ScheduleTypeDescription Description of the schedule type
 * @property CarbonImmutable|null $StartDate Start date of the schedule
 * @property int|null $StartWeek Week to start the schedule from for an employee
 */
class Schedule extends Entity
{
    public const string PATH = 'hrm/Schedules';

    public const array METHODS = ['GET'];

    public const ?string SCOPE = 'hrm-employees';

    public const array TYPES = [
        'ID' => 'guid',
        'Active' => 'int',
        'AverageHours' => 'float',
        'BillabilityTarget' => 'float',
        'Code' => 'string',
        'Created' => 'datetime',
        'Creator' => 'guid',
        'CreatorFullName' => 'string',
        'Days' => 'float',
        'Description' => 'string',
        'Division' => 'int',
        'Employee' => 'guid',
        'EmployeeFullName' => 'string',
        'Employment' => 'guid',
        'EmploymentCLA' => 'guid',
        'EmploymentHID' => 'int',
        'EmploymentNumber' => 'int',
        'EndDate' => 'datetime',
        'Hours' => 'float',
        'LeaveHoursCompensation' => 'float',
        'Main' => 'int',
        'Modified' => 'datetime',
        'Modifier' => 'guid',
        'ModifierFullName' => 'string',
        'PaymentParttimeFactor' => 'float',
        'ScheduleEntries' => 'mixed',
        'ScheduleType' => 'int',
        'ScheduleTypeDescription' => 'string',
        'StartDate' => 'datetime',
        'StartWeek' => 'int',
    ];
}
