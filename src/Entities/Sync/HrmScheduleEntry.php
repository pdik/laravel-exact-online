<?php

declare(strict_types=1);

namespace Pdik\ExactOnline\Entities\Sync;

use Carbon\CarbonImmutable;
use Pdik\ExactOnline\Entities\Entity;

/**
 * /api/v1/{division}/sync/HRM/ScheduleEntries (GET)
 *
 * @see https://start.exactonline.nl/docs/HlpRestAPIResourcesDetails.aspx?name=SyncHRMScheduleEntries
 *
 * @property int|null $Timestamp Timestamp
 * @property bool|null $Break This property is for Schedule type 4 (Time frames per day). Set to true if there is break time else false.
 * @property string|null $BreakEndTime This is the break end time. This property is for Schedule type 4 (Time frames per day)
 * @property string|null $BreakStartTime This is the break start time. This property is for Schedule type 4 (Time frames per day)
 * @property CarbonImmutable|null $Created Created date.
 * @property string|null $Creator User ID of creator.
 * @property string|null $CreatorFullName Name of creator
 * @property int|null $Day The day in the week. 0 - Monday; 1 - Tuesday; 2 - Wednesday; 3 - Thursday; 4 - Friday; 5 - Saturday; 6 - Sunday
 * @property bool|null $DayIsSelected This property is required for Schedule type 2 (Hours and specific days).
 * @property int|null $Division Division code
 * @property string|null $Employee Identifier of the employee
 * @property string|null $EmployeeFullName Name of employee
 * @property string|null $Employment Employment ID
 * @property int|null $EmploymentNumber Employment number
 * @property string|null $EndTime This is the end time of the work day. This property is for Schedule type 4 (Time frames per day)
 * @property string|null $Hours Set the total number of hours for per day. This property is for Schedule type 3 (Hours per day). Values should be in 'HH:mm' format, eg : 08...
 * @property string|null $ID Primary key
 * @property CarbonImmutable|null $Modified Last modified date.
 * @property string|null $Modifier User ID of modifier.
 * @property string|null $ModifierFullName Name of modifier
 * @property string|null $Schedule The id of the schedule linked to this schedule entry.
 * @property int|null $ScheduleActivityType Obsolete
 * @property int|null $ScheduleType This is the schedule type id based on the Schedule. 1 - Hours and average days; 2 - Hours and specific days; 3 - Hours per day; 4 - Time fra...
 * @property string|null $StartTime This is the start time of the work day. This property is for Schedule type 4 (Time frames per day)
 * @property int|null $WeekNumber This is the week number .
 */
class HrmScheduleEntry extends Entity
{
    public const string PATH = 'sync/HRM/ScheduleEntries';

    public const array METHODS = ['GET'];

    public const array KEY = ['Timestamp'];

    public const ?string SCOPE = 'hrm-employees';

    public const array TYPES = [
        'Timestamp' => 'int64',
        'Break' => 'bool',
        'BreakEndTime' => 'string',
        'BreakStartTime' => 'string',
        'Created' => 'datetime',
        'Creator' => 'guid',
        'CreatorFullName' => 'string',
        'Day' => 'int',
        'DayIsSelected' => 'bool',
        'Division' => 'int',
        'Employee' => 'guid',
        'EmployeeFullName' => 'string',
        'Employment' => 'guid',
        'EmploymentNumber' => 'int',
        'EndTime' => 'string',
        'Hours' => 'string',
        'ID' => 'guid',
        'Modified' => 'datetime',
        'Modifier' => 'guid',
        'ModifierFullName' => 'string',
        'Schedule' => 'guid',
        'ScheduleActivityType' => 'int',
        'ScheduleType' => 'int',
        'StartTime' => 'string',
        'WeekNumber' => 'int',
    ];
}
