<?php

declare(strict_types=1);

namespace Pdik\ExactOnline\Entities\Payroll;

use Carbon\CarbonImmutable;
use Pdik\ExactOnline\Entities\Entity;

/**
 * /api/v1/beta/{division}/payroll/PayrollTransactionsByPayrollYear (GET) [beta]
 *
 * @see https://start.exactonline.nl/docs/HlpRestAPIResourcesDetails.aspx?name=PayrollPayrollTransactionsByPayrollYear
 *
 * @property string|null $ID Transaction
 * @property float|null $CalculatedAmount Calculated amount
 * @property float|null $CalculatedBaseValue Calculated base value
 * @property float|null $CalculatedFranchise Calculated franchise
 * @property float|null $CalculatedMaximum Calculated maximum
 * @property float|null $CalculatedNumber Calculated number
 * @property string|null $CostCenter Cost center
 * @property string|null $CostCenterCode Cost center code
 * @property string|null $CostCenterDescription Cost center description
 * @property string|null $CostUnit Cost unit
 * @property string|null $CostUnitCode Cost unit code
 * @property string|null $CostUnitDescription Cost unit description
 * @property CarbonImmutable|null $Created Creation date
 * @property string|null $Creator Creator
 * @property string|null $CreatorFullName Creator full name
 * @property CarbonImmutable|null $Date Date
 * @property string|null $Department Department
 * @property string|null $DepartmentCode Department code
 * @property string|null $DepartmentDescription Department description
 * @property int|null $Division Division code
 * @property string|null $Employee Employee
 * @property int|null $EmployeeHID Employee number
 * @property string|null $Employment Employment
 * @property string|null $EmploymentConditionGroup Employment condition group
 * @property string|null $EmploymentConditionGroupCode Employment condition group code
 * @property string|null $EmploymentConditionGroupDescription Employment condition group description
 * @property float|null $EntryAmount Entry amount
 * @property float|null $EntryBase Entry base
 * @property float|null $EntryNumber Entry number
 * @property float|null $EntryPercentage Entry percentage
 * @property float|null $EntryPercentage2 Second entry percentage
 * @property int|null $EntryType Entry type
 * @property string|null $EntryTypeDescription Entry type description
 * @property int|null $Frequency Frequency: 1 - Yearly, 2 - Quarterly, 3 - Monthly, 4 - 4-weekly, 5 - Weekly, 11 - Yearly (Pro forma), 12 - Quarterly (Pro forma), 13 - Month...
 * @property string|null $FullName Name of employee
 * @property CarbonImmutable|null $ModifiedDate Last modified date
 * @property string|null $Modifier Modifier
 * @property string|null $ModifierFullName Modifier full name
 * @property string|null $PayrollAgentCategory Payroll agent category
 * @property string|null $PayrollComponent Payroll component
 * @property string|null $PayrollComponentCode Payroll component code
 * @property string|null $PayrollComponentDescription Payroll component description
 * @property int|null $PayrollComponentType Payroll component type
 * @property string|null $PayrollComponentTypeDescription Payroll component type description
 * @property string|null $PayrollRun Payroll run
 * @property string|null $PayrollRunCode Payroll run code
 * @property int|null $PayrollYear Payroll year
 * @property int|null $Period Period
 * @property int|null $Status Transaction status: 1 - Not entered, 2 - Entered, 3 - Open, 4 - Calculated, 5 - Approved, 6 - Finalized, 7 - Deleted
 * @property int|null $Type Transaction type
 * @property string|null $TypeDescription Transaction type description
 */
class PayrollTransactionsByPayrollYear extends Entity
{
    public const string PATH = 'payroll/PayrollTransactionsByPayrollYear';

    public const array METHODS = ['GET'];

    public const ?string SCOPE = 'hrm-payroll';

    public const bool BETA = true;

    public const string PREFIX = 'beta/{division}/';

    public const array TYPES = [
        'ID' => 'guid',
        'CalculatedAmount' => 'float',
        'CalculatedBaseValue' => 'float',
        'CalculatedFranchise' => 'float',
        'CalculatedMaximum' => 'float',
        'CalculatedNumber' => 'float',
        'CostCenter' => 'string',
        'CostCenterCode' => 'string',
        'CostCenterDescription' => 'string',
        'CostUnit' => 'string',
        'CostUnitCode' => 'string',
        'CostUnitDescription' => 'string',
        'Created' => 'datetime',
        'Creator' => 'guid',
        'CreatorFullName' => 'string',
        'Date' => 'datetime',
        'Department' => 'guid',
        'DepartmentCode' => 'string',
        'DepartmentDescription' => 'string',
        'Division' => 'int',
        'Employee' => 'guid',
        'EmployeeHID' => 'int',
        'Employment' => 'guid',
        'EmploymentConditionGroup' => 'guid',
        'EmploymentConditionGroupCode' => 'string',
        'EmploymentConditionGroupDescription' => 'string',
        'EntryAmount' => 'float',
        'EntryBase' => 'float',
        'EntryNumber' => 'float',
        'EntryPercentage' => 'float',
        'EntryPercentage2' => 'float',
        'EntryType' => 'int',
        'EntryTypeDescription' => 'string',
        'Frequency' => 'int',
        'FullName' => 'string',
        'ModifiedDate' => 'datetime',
        'Modifier' => 'guid',
        'ModifierFullName' => 'string',
        'PayrollAgentCategory' => 'string',
        'PayrollComponent' => 'guid',
        'PayrollComponentCode' => 'string',
        'PayrollComponentDescription' => 'string',
        'PayrollComponentType' => 'int',
        'PayrollComponentTypeDescription' => 'string',
        'PayrollRun' => 'guid',
        'PayrollRunCode' => 'string',
        'PayrollYear' => 'int',
        'Period' => 'int',
        'Status' => 'int',
        'Type' => 'int',
        'TypeDescription' => 'string',
    ];

    public const ?array FILTERABLE = [
        'Employment',
        'Frequency',
        'PayrollComponent',
        'PayrollYear',
        'Period',
        'Status',
    ];
}
