<?php

declare(strict_types=1);

namespace Pdik\ExactOnline\Entities\Payroll;

use Carbon\CarbonImmutable;
use Pdik\ExactOnline\Entities\Entity;

/**
 * /api/v1/{division}/payroll/EmploymentOrganizations (GET)
 *
 * @see https://start.exactonline.nl/docs/HlpRestAPIResourcesDetails.aspx?name=PayrollEmploymentOrganizations
 *
 * @property string|null $ID Primary key
 * @property string|null $CostCenter Cost center code
 * @property string|null $CostCenterDescription Description of cost center
 * @property string|null $CostUnit Cost unit code
 * @property string|null $CostUnitDescription Description of cost unit
 * @property CarbonImmutable|null $Created Creation date
 * @property string|null $Creator User ID of creator
 * @property string|null $CreatorFullName Name of creator
 * @property string|null $Department ID of department
 * @property string|null $DepartmentCode Department code
 * @property string|null $DepartmentDescription Department description for organization
 * @property int|null $Division Division code
 * @property string|null $Employee ID of employee
 * @property string|null $EmployeeFullName Name of employee
 * @property int|null $EmployeeHID Numeric ID of the employee
 * @property string|null $Employment Employment ID
 * @property int|null $EmploymentHID Obsolete
 * @property int|null $EmploymentNumber Employment number
 * @property CarbonImmutable|null $EndDate Organization end date Note : This property only supported for successor
 * @property string|null $JobTitle ID of job title
 * @property string|null $JobTitleCode Job title code
 * @property string|null $JobTitleDescription Job title description
 * @property CarbonImmutable|null $Modified Last modified date
 * @property string|null $Modifier User ID of modifier
 * @property string|null $ModifierFullName Name of modifier
 * @property string|null $Notes Obsolete
 * @property CarbonImmutable|null $StartDate Organization start date Note : This property only supported for successor
 */
class EmploymentOrganization extends Entity
{
    public const string PATH = 'payroll/EmploymentOrganizations';

    public const array METHODS = ['GET'];

    public const ?string SCOPE = 'hrm-payroll';

    public const array TYPES = [
        'ID' => 'guid',
        'CostCenter' => 'string',
        'CostCenterDescription' => 'string',
        'CostUnit' => 'string',
        'CostUnitDescription' => 'string',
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
        'Employment' => 'guid',
        'EmploymentHID' => 'int',
        'EmploymentNumber' => 'int',
        'EndDate' => 'datetime',
        'JobTitle' => 'guid',
        'JobTitleCode' => 'string',
        'JobTitleDescription' => 'string',
        'Modified' => 'datetime',
        'Modifier' => 'guid',
        'ModifierFullName' => 'string',
        'Notes' => 'string',
        'StartDate' => 'datetime',
    ];
}
