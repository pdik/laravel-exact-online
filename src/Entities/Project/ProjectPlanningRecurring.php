<?php

declare(strict_types=1);

namespace Pdik\ExactOnline\Entities\Project;

use Carbon\CarbonImmutable;
use Pdik\ExactOnline\Entities\Entity;

/**
 * /api/v1/{division}/project/ProjectPlanningRecurring (GET, POST, PUT, DELETE)
 *
 * @see https://start.exactonline.nl/docs/HlpRestAPIResourcesDetails.aspx?name=ProjectProjectPlanningRecurring
 *
 * @property string|null $ID Primary key
 * @property string|null $Account Account linked to the recurring planning
 * @property string|null $AccountCode Code of Account
 * @property string|null $AccountName Name of Account
 * @property int|null $BGTStatus Status of the project planning process, 1 = To be processed, 2 = Processed, 3 = Failed
 * @property CarbonImmutable|null $Created Creation date
 * @property string|null $Creator User ID of creator
 * @property string|null $CreatorFullName Name of creator
 * @property string|null $CustomField Custom field endpoint. Provided only for the Exact Online Premium users.
 * @property int|null $DayOrThe Indicates whether the recurring planning is day of the month or weekday of the month
 * @property string|null $Description Description of recurring planning
 * @property int|null $Division Division code
 * @property string|null $Employee Employee linked to the recurring planning
 * @property string|null $EmployeeCode Code of employee
 * @property int|null $EmployeeHID Numeric ID of the employee
 * @property CarbonImmutable|null $EndDate End date of the recurring planning
 * @property int|null $EndDateOrAfter Indicates whether the recurring planning is end on end date or end after number of times
 * @property CarbonImmutable|null $EndTime End time for the recurring planning to be active
 * @property float|null $Hours Number of hours for the recurring planning
 * @property string|null $HourType Hour type of the recurring planning, item with 'Time' type
 * @property string|null $HourTypeCode Code of the hour type
 * @property string|null $HourTypeDescription Description of the hour type
 * @property CarbonImmutable|null $Modified Date modified
 * @property string|null $Modifier Modifier user ID
 * @property string|null $ModifierFullName Modifier name
 * @property int|null $MonthPatternDay Day of the monthly recurring
 * @property int|null $MonthPatternOrdinalDay Ordinal number of week day for the monthly recurring planning, 1 = first, 2 = second, 3 = third, 4 = fourth, 31 = last
 * @property int|null $MonthPatternOrdinalWeek Ordinal week day of the monthly recurring planning, 1 = Monday, 2 = Tuesday, 3 = Wednesday, 4 = Thursday, 5 = Friday, 6 = Saturday, 7 = Sund...
 * @property string|null $Notes For additional information about recurring planning
 * @property int|null $NumberOfRecurrences Number of times the planning recurs
 * @property bool|null $OverAllocate Indicates whether the entries can have over allocated planning hours
 * @property int|null $PatternFrequency Number of planning times for weekly or monthly recurring planning
 * @property string|null $Project Project linked to the recurring planning
 * @property string|null $ProjectCode Code of project
 * @property string|null $ProjectDescription Description of project
 * @property int|null $ProjectPlanningRecurringType Type of the recurring planning, 1 = weekly, 2 = monthly
 * @property string|null $ProjectWBS WBS linked to the recurring planning
 * @property string|null $ProjectWBSDescription Description of WBS
 * @property CarbonImmutable|null $StartDate Start date of the recurring planning
 * @property CarbonImmutable|null $StartTime Start time for the recurring planning to be active
 * @property int|null $Status Status of the project planning, 1 = Reserved, 2 = Planned
 * @property int|null $WeekPatternDay Week day for the weekly recurring planning
 * @property bool|null $WeekPatternFriday Create planning on Friday, apply to weekly pattern recurring planning only
 * @property bool|null $WeekPatternMonday Create planning on Monday, apply to weekly pattern recurring planning only
 * @property bool|null $WeekPatternSaturday Create planning on Saturday, apply to weekly pattern recurring planning only
 * @property bool|null $WeekPatternSunday Create planning on Sunday, apply to weekly pattern recurring planning only
 * @property bool|null $WeekPatternThursday Create planning on Thursday, apply to weekly pattern recurring planning only
 * @property bool|null $WeekPatternTuesday Create planning on Tuesday, apply to weekly pattern recurring planning only
 * @property bool|null $WeekPatternWednesday Create planning on Wednesday, apply to weekly pattern recurring planning only
 */
class ProjectPlanningRecurring extends Entity
{
    public const string PATH = 'project/ProjectPlanningRecurring';

    public const array METHODS = ['GET', 'POST', 'PUT', 'DELETE'];

    public const ?string SCOPE = 'projects-projects';

    public const array TYPES = [
        'ID' => 'guid',
        'Account' => 'guid',
        'AccountCode' => 'string',
        'AccountName' => 'string',
        'BGTStatus' => 'int',
        'Created' => 'datetime',
        'Creator' => 'guid',
        'CreatorFullName' => 'string',
        'CustomField' => 'string',
        'DayOrThe' => 'int',
        'Description' => 'string',
        'Division' => 'int',
        'Employee' => 'guid',
        'EmployeeCode' => 'string',
        'EmployeeHID' => 'int',
        'EndDate' => 'datetime',
        'EndDateOrAfter' => 'int',
        'EndTime' => 'datetime',
        'Hours' => 'float',
        'HourType' => 'guid',
        'HourTypeCode' => 'string',
        'HourTypeDescription' => 'string',
        'Modified' => 'datetime',
        'Modifier' => 'guid',
        'ModifierFullName' => 'string',
        'MonthPatternDay' => 'int',
        'MonthPatternOrdinalDay' => 'int',
        'MonthPatternOrdinalWeek' => 'int',
        'Notes' => 'string',
        'NumberOfRecurrences' => 'int',
        'OverAllocate' => 'bool',
        'PatternFrequency' => 'int',
        'Project' => 'guid',
        'ProjectCode' => 'string',
        'ProjectDescription' => 'string',
        'ProjectPlanningRecurringType' => 'int',
        'ProjectWBS' => 'guid',
        'ProjectWBSDescription' => 'string',
        'StartDate' => 'datetime',
        'StartTime' => 'datetime',
        'Status' => 'int',
        'WeekPatternDay' => 'int',
        'WeekPatternFriday' => 'bool',
        'WeekPatternMonday' => 'bool',
        'WeekPatternSaturday' => 'bool',
        'WeekPatternSunday' => 'bool',
        'WeekPatternThursday' => 'bool',
        'WeekPatternTuesday' => 'bool',
        'WeekPatternWednesday' => 'bool',
    ];

    public const array REQUIRED = [
        'Description',
        'Employee',
        'HourType',
        'StartDate',
        'Status',
    ];

    public const array READ_ONLY = [
        'AccountCode',
        'AccountName',
        'BGTStatus',
        'Created',
        'Creator',
        'CreatorFullName',
        'CustomField',
        'DayOrThe',
        'Division',
        'EmployeeCode',
        'EmployeeHID',
        'EndDateOrAfter',
        'HourTypeCode',
        'HourTypeDescription',
        'Modified',
        'Modifier',
        'ModifierFullName',
        'ProjectCode',
        'ProjectDescription',
        'ProjectWBSDescription',
        'WeekPatternDay',
    ];

    public const array CREATE_ONLY = [
        'ID',
    ];
}
