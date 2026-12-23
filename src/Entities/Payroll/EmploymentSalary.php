<?php

declare(strict_types=1);

namespace Pdik\ExactOnline\Entities\Payroll;

use Carbon\CarbonImmutable;
use Pdik\ExactOnline\Entities\Entity;

/**
 * /api/v1/{division}/payroll/EmploymentSalaries (GET)
 *
 * @see https://start.exactonline.nl/docs/HlpRestAPIResourcesDetails.aspx?name=PayrollEmploymentSalaries
 *
 * @property string|null $ID Primary key
 * @property int|null $AmountType Salary Section: Salary type Value: 0 - Gross, 1 - Net.
 * @property string|null $AmountTypeDescription Salary Section: Salary type description When AmountType value is 0, return 'Gross' When AmountType value 1, return 'Net'
 * @property bool|null $AutoCorrection Confirmation: Create Auto Correction When the 'payroll run' already finalized and the update is made to the employment salary amount, the sy...
 * @property float|null $AverageDaysPerWeek The average number of contract days that an employee works per week
 * @property float|null $AverageHoursPerWeek The average number of contract hours that an employee works per week
 * @property float|null $BillabilityTarget Schedule Section: Billability target
 * @property CarbonImmutable|null $Created Creation date
 * @property string|null $Creator User ID of creator
 * @property string|null $CreatorFullName Name of creator
 * @property string|null $Description General section: Custom description
 * @property int|null $Division Division code
 * @property string|null $Employee Employee ID
 * @property string|null $EmployeeFullName Name of employee
 * @property int|null $EmployeeHID Employee number
 * @property string|null $Employment Employment
 * @property int|null $EmploymentHID Obsolete
 * @property int|null $EmploymentNumber Employment number
 * @property int|null $EmploymentSalaryType Salary type of employment. 1 - Periodical (fixed), 2 - Per hour (variable)
 * @property string|null $EmploymentSalaryTypeDescription Salary type description
 * @property CarbonImmutable|null $EndDate Salary record end date Note : This property only supported for successor.
 * @property float|null $ExternalRate Rate Section: External rate
 * @property int|null $Frequency Frequency: 1 - Yearly, 2 - Quarterly, 3 - Monthly, 4 - 4-weekly, 5 - Weekly, 11 - Yearly (Pro forma), 12 - Quarterly (Pro forma), 13 - Month...
 * @property string|null $FrequencyDescription Payroll period frequency description
 * @property float|null $FulltimeAmount Salary when working fulltime
 * @property float|null $HourlyWage Hourly wage
 * @property float|null $IntercompanyRate Rate Section: Intercompany rate
 * @property float|null $InternalRate Internal rate for time & billing or professional service user
 * @property int|null $JobLevel Employee job level in context of a wage scale
 * @property CarbonImmutable|null $Modified Last modified date
 * @property string|null $Modifier User ID of modifier
 * @property string|null $ModifierFullName Name of modifier
 * @property float|null $ParttimeAmount Salary when working parttime
 * @property float|null $ParttimeFactor Contract hours / Fulltime contract hours
 * @property int|null $SalaryBasedType Salary Section: Salary based on. Value: 0 - Manual entry, 1 - Wagescale, 2 - Minimum wage, 3 - Minimum hourly wage
 * @property string|null $SalaryBasedTypeDescription When SalaryBasedType value is 0, return 'Manual entry' When SalaryBasedType value 1, return 'Wage scale' When SalaryBasedType value 2, retur...
 * @property string|null $Scale Employee wage scale
 * @property string|null $Schedule Employment schedule
 * @property string|null $ScheduleCode Employment schedule code
 * @property string|null $ScheduleDescription Description of employment schedule
 * @property CarbonImmutable|null $StartDate Salary record start date Note : This property only supported for successor.
 * @property string|null $WageScale Salary Section: Wagescale ID
 * @property int|null $WageScalePeriod Salary Section: Period for automatic step increase
 * @property string|null $WageScaleStep Salary Section: Wagescale Step Code
 */
class EmploymentSalary extends Entity
{
    public const string PATH = 'payroll/EmploymentSalaries';

    public const array METHODS = ['GET'];

    public const ?string SCOPE = 'hrm-payroll';

    public const array TYPES = [
        'ID' => 'guid',
        'AmountType' => 'int',
        'AmountTypeDescription' => 'string',
        'AutoCorrection' => 'bool',
        'AverageDaysPerWeek' => 'float',
        'AverageHoursPerWeek' => 'float',
        'BillabilityTarget' => 'float',
        'Created' => 'datetime',
        'Creator' => 'guid',
        'CreatorFullName' => 'string',
        'Description' => 'string',
        'Division' => 'int',
        'Employee' => 'guid',
        'EmployeeFullName' => 'string',
        'EmployeeHID' => 'int',
        'Employment' => 'guid',
        'EmploymentHID' => 'int',
        'EmploymentNumber' => 'int',
        'EmploymentSalaryType' => 'int',
        'EmploymentSalaryTypeDescription' => 'string',
        'EndDate' => 'datetime',
        'ExternalRate' => 'float',
        'Frequency' => 'int',
        'FrequencyDescription' => 'string',
        'FulltimeAmount' => 'float',
        'HourlyWage' => 'float',
        'IntercompanyRate' => 'float',
        'InternalRate' => 'float',
        'JobLevel' => 'int',
        'Modified' => 'datetime',
        'Modifier' => 'guid',
        'ModifierFullName' => 'string',
        'ParttimeAmount' => 'float',
        'ParttimeFactor' => 'float',
        'SalaryBasedType' => 'int',
        'SalaryBasedTypeDescription' => 'string',
        'Scale' => 'string',
        'Schedule' => 'guid',
        'ScheduleCode' => 'string',
        'ScheduleDescription' => 'string',
        'StartDate' => 'datetime',
        'WageScale' => 'guid',
        'WageScalePeriod' => 'int',
        'WageScaleStep' => 'string',
    ];
}
