<?php

declare(strict_types=1);

namespace Pdik\ExactOnline\Entities\Payroll;

use Carbon\CarbonImmutable;
use Pdik\ExactOnline\Entities\Entity;

/**
 * /api/v1/{division}/payroll/ActiveEmployments (GET)
 *
 * @see https://start.exactonline.nl/docs/HlpRestAPIResourcesDetails.aspx?name=PayrollActiveEmployments
 *
 * @property string|null $ID Primary key
 * @property float|null $AverageDaysPerWeek The average number of contract days that an employee works per week
 * @property float|null $AverageHoursPerWeek The average number of contract hours that an employee works per week
 * @property string|null $Contract Employment contract ID
 * @property string|null $ContractDocument Document ID of the employment contract
 * @property CarbonImmutable|null $ContractEndDate End date of employment contract
 * @property CarbonImmutable|null $ContractProbationEndDate Employment probation end date
 * @property int|null $ContractProbationPeriod Employment probation period
 * @property CarbonImmutable|null $ContractStartDate Start date of employment contract
 * @property int|null $ContractType Type of employment contract. 1 - Definite, 2 - Indefinite, 3 - External
 * @property string|null $ContractTypeDescription Description of employment contract type
 * @property CarbonImmutable|null $Created Creation date
 * @property string|null $Creator User ID of creator
 * @property string|null $CreatorFullName Name of creator
 * @property string|null $Department Department of employee
 * @property string|null $DepartmentCode Department code of employee
 * @property string|null $DepartmentDescription Description of department
 * @property int|null $Division Division code
 * @property string|null $Employee Employee ID
 * @property string|null $EmployeeFullName Name of employee
 * @property int|null $EmployeeHID Numeric number of Employee
 * @property string|null $EmploymentOrganization Organization of employment
 * @property CarbonImmutable|null $EndDate End date of employment
 * @property int|null $HID Numeric ID of the employment
 * @property float|null $HourlyWage Hourly wage
 * @property float|null $InternalRate Internal rate for time & billing or professional service user
 * @property string|null $Jobtitle Job title of employee
 * @property string|null $JobtitleDescription Description of job title
 * @property CarbonImmutable|null $Modified Last modified date
 * @property string|null $Modifier User ID of modifier
 * @property string|null $ModifierFullName Name of modifier
 * @property int|null $ReasonEnd ID of employment ended
 * @property string|null $ReasonEndDescription Reason of end of employment
 * @property int|null $ReasonEndFlex Reason of ended flexible employment
 * @property string|null $ReasonEndFlexDescription Other reason for end of employment
 * @property string|null $Salary Employment salary
 * @property string|null $Schedule Work schedule
 * @property float|null $ScheduleAverageHours Average hours per week in a schedule.
 * @property string|null $ScheduleCode Work schedule code
 * @property float|null $ScheduleDays Number of days of work per week
 * @property string|null $ScheduleDescription Description of work schedule
 * @property float|null $ScheduleHours Number of work hours per week.
 * @property CarbonImmutable|null $StartDate Start date of employment
 * @property CarbonImmutable|null $StartDateOrganization Start date of the employee in the organization. This field is used to count the years in service.
 */
class ActiveEmployment extends Entity
{
    public const string PATH = 'payroll/ActiveEmployments';

    public const array METHODS = ['GET'];

    public const ?string SCOPE = 'hrm-payroll';

    public const array TYPES = [
        'ID' => 'guid',
        'AverageDaysPerWeek' => 'float',
        'AverageHoursPerWeek' => 'float',
        'Contract' => 'guid',
        'ContractDocument' => 'guid',
        'ContractEndDate' => 'datetime',
        'ContractProbationEndDate' => 'datetime',
        'ContractProbationPeriod' => 'int',
        'ContractStartDate' => 'datetime',
        'ContractType' => 'int',
        'ContractTypeDescription' => 'string',
        'Created' => 'datetime',
        'Creator' => 'guid',
        'CreatorFullName' => 'string',
        'Department' => 'guid',
        'DepartmentCode' => 'string',
        'DepartmentDescription' => 'string',
        'Division' => 'int',
        'Employee' => 'guid',
        'EmployeeFullName' => 'string',
        'EmployeeHID' => 'int',
        'EmploymentOrganization' => 'guid',
        'EndDate' => 'datetime',
        'HID' => 'int',
        'HourlyWage' => 'float',
        'InternalRate' => 'float',
        'Jobtitle' => 'guid',
        'JobtitleDescription' => 'string',
        'Modified' => 'datetime',
        'Modifier' => 'guid',
        'ModifierFullName' => 'string',
        'ReasonEnd' => 'int',
        'ReasonEndDescription' => 'string',
        'ReasonEndFlex' => 'int',
        'ReasonEndFlexDescription' => 'string',
        'Salary' => 'guid',
        'Schedule' => 'guid',
        'ScheduleAverageHours' => 'float',
        'ScheduleCode' => 'string',
        'ScheduleDays' => 'float',
        'ScheduleDescription' => 'string',
        'ScheduleHours' => 'float',
        'StartDate' => 'datetime',
        'StartDateOrganization' => 'datetime',
    ];
}
