<?php

declare(strict_types=1);

namespace Pdik\ExactOnline\Entities\Sync;

use Carbon\CarbonImmutable;
use Pdik\ExactOnline\Entities\Entity;

/**
 * /api/v1/{division}/sync/HRM/LeaveAbsenceHoursByDay (GET)
 *
 * @see https://start.exactonline.nl/docs/HlpRestAPIResourcesDetails.aspx?name=SyncHRMLeaveAbsenceHoursByDay
 *
 * @property int|null $Timestamp Timestamp
 * @property CarbonImmutable|null $Created Creation date
 * @property CarbonImmutable|null $Date Date of leave or absence
 * @property int|null $Division Division code
 * @property string|null $Employee ID of employee linked to the leave or absence
 * @property string|null $EmployeeFullName Employee full name
 * @property int|null $EmployeeHID Numeric ID of the employee
 * @property string|null $Employment Employment ID
 * @property int|null $EmploymentHID Numeric ID of the employment
 * @property CarbonImmutable|null $EndTime End time of leave or absence
 * @property int|null $ExternalIDInt Unique ID from external source. Eg. Exact Online HR
 * @property int|null $ExternalLeaveAbsenceType Unique leave or absence type from external source. Eg. Exact Online HR
 * @property float|null $Hours Hours of leave or absence
 * @property string|null $ID Primary key
 * @property CarbonImmutable|null $Modified Last modified date
 * @property CarbonImmutable|null $StartTime Start time of leave or absence
 * @property int|null $Status Status, 1 = Submitted, 2 = Approved Note: Submitted status is only applicable for Type = Leave
 * @property int|null $Type Type, 0 = Leave, 1 = Absence Note: Absence type is only allow for Status = Approved
 */
class HrmLeaveAbsenceHoursByDay extends Entity
{
    public const string PATH = 'sync/HRM/LeaveAbsenceHoursByDay';

    public const array METHODS = ['GET'];

    public const array KEY = ['Timestamp'];

    public const ?string SCOPE = 'hrm-employees';

    public const array TYPES = [
        'Timestamp' => 'int64',
        'Created' => 'datetime',
        'Date' => 'datetime',
        'Division' => 'int',
        'Employee' => 'guid',
        'EmployeeFullName' => 'string',
        'EmployeeHID' => 'int',
        'Employment' => 'guid',
        'EmploymentHID' => 'int',
        'EndTime' => 'datetime',
        'ExternalIDInt' => 'int64',
        'ExternalLeaveAbsenceType' => 'int64',
        'Hours' => 'float',
        'ID' => 'guid',
        'Modified' => 'datetime',
        'StartTime' => 'datetime',
        'Status' => 'int',
        'Type' => 'int',
    ];
}
