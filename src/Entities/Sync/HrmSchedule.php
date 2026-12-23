<?php

declare(strict_types=1);

namespace Pdik\ExactOnline\Entities\Sync;

use Carbon\CarbonImmutable;
use Pdik\ExactOnline\Entities\Entity;

/**
 * /api/v1/{division}/sync/HRM/Schedules (GET)
 *
 * @see https://start.exactonline.nl/docs/HlpRestAPIResourcesDetails.aspx?name=SyncHRMSchedules
 *
 * @property int|null $Timestamp Timestamp
 * @property float|null $AverageHours Average hours per week in a schedule
 * @property float|null $BillabilityTarget Billability target
 * @property string|null $Code Schedule code
 * @property CarbonImmutable|null $Created Creation date
 * @property string|null $Creator ID of creator
 * @property string|null $CreatorFullName Name of the creator
 * @property float|null $Days Average days per week in the schedule
 * @property string|null $Description Description of the schedule
 * @property int|null $Division Division code
 * @property string|null $Employment Employment ID for schedule
 * @property int|null $EmploymentHID Employment number
 * @property CarbonImmutable|null $EndDate End date of the schedule
 * @property float|null $Hours Number of hours per week in a CLA for which the schedule is built
 * @property string|null $ID Primary key
 * @property float|null $LeaveHoursCompensation Number of hours which are built up each week for later leave
 * @property int|null $Main Indication if the schedule is a main schedule for a CLA. 1 = Yes, 0 = No
 * @property CarbonImmutable|null $Modified Last modified date
 * @property string|null $Modifier ID of modifier
 * @property string|null $ModifierFullName Name of the modifier
 * @property float|null $PaymentParttimeFactor Part-time factor for payroll calculation. Value between 0 and 1
 * @property int|null $ScheduleType Type of schedule. 1 = Hours and average days, 2 = Hours and specific days, 3 = Hours per day, 4 = Time frames per day
 * @property string|null $ScheduleTypeDescription Description of the schedule type
 * @property CarbonImmutable|null $StartDate Start date of the schedule
 * @property int|null $StartWeek Week to start the schedule from for an employee
 */
class HrmSchedule extends Entity
{
    public const string PATH = 'sync/HRM/Schedules';

    public const array METHODS = ['GET'];

    public const array KEY = ['Timestamp'];

    public const ?string SCOPE = 'hrm-employees';

    public const array TYPES = [
        'Timestamp' => 'int64',
        'AverageHours' => 'float',
        'BillabilityTarget' => 'float',
        'Code' => 'string',
        'Created' => 'datetime',
        'Creator' => 'guid',
        'CreatorFullName' => 'string',
        'Days' => 'float',
        'Description' => 'string',
        'Division' => 'int',
        'Employment' => 'guid',
        'EmploymentHID' => 'int',
        'EndDate' => 'datetime',
        'Hours' => 'float',
        'ID' => 'guid',
        'LeaveHoursCompensation' => 'float',
        'Main' => 'int',
        'Modified' => 'datetime',
        'Modifier' => 'guid',
        'ModifierFullName' => 'string',
        'PaymentParttimeFactor' => 'float',
        'ScheduleType' => 'int',
        'ScheduleTypeDescription' => 'string',
        'StartDate' => 'datetime',
        'StartWeek' => 'int',
    ];
}
