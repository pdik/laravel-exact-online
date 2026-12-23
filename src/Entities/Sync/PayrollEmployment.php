<?php

declare(strict_types=1);

namespace Pdik\ExactOnline\Entities\Sync;

use Carbon\CarbonImmutable;
use Pdik\ExactOnline\Entities\Entity;

/**
 * /api/v1/{division}/sync/Payroll/Employments (GET)
 *
 * @see https://start.exactonline.nl/docs/HlpRestAPIResourcesDetails.aspx?name=SyncPayrollEmployments
 *
 * @property int|null $Timestamp Timestamp
 * @property CarbonImmutable|null $Created Creation date
 * @property string|null $Creator User ID of creator
 * @property string|null $CreatorFullName Name of creator
 * @property int|null $Division Division code
 * @property string|null $Employee Employee ID
 * @property string|null $EmployeeFullName Name of employee
 * @property int|null $EmployeeHID Numeric number of Employee
 * @property int|null $EmploymentNumber Employment number
 * @property CarbonImmutable|null $EndDate End date of employment
 * @property string|null $ID Primary key
 * @property CarbonImmutable|null $Modified Last modified date
 * @property string|null $Modifier User ID of modifier
 * @property string|null $ModifierFullName Name of modifier
 * @property int|null $ReasonEnd ID of employment ended
 * @property string|null $ReasonEndDescription Reason of end of employment
 * @property int|null $ReasonEndFlex Reason of ended flexible employment
 * @property string|null $ReasonEndFlexDescription Other reason for end of employment
 * @property CarbonImmutable|null $StartDate Start date of employment
 * @property CarbonImmutable|null $StartDateOrganization Start date of the employee in the organization. This field is used to count the years in service.
 */
class PayrollEmployment extends Entity
{
    public const string PATH = 'sync/Payroll/Employments';

    public const array METHODS = ['GET'];

    public const array KEY = ['Timestamp'];

    public const ?string SCOPE = 'hrm-payroll';

    public const array TYPES = [
        'Timestamp' => 'int64',
        'Created' => 'datetime',
        'Creator' => 'guid',
        'CreatorFullName' => 'string',
        'Division' => 'int',
        'Employee' => 'guid',
        'EmployeeFullName' => 'string',
        'EmployeeHID' => 'int',
        'EmploymentNumber' => 'int',
        'EndDate' => 'datetime',
        'ID' => 'guid',
        'Modified' => 'datetime',
        'Modifier' => 'guid',
        'ModifierFullName' => 'string',
        'ReasonEnd' => 'int',
        'ReasonEndDescription' => 'string',
        'ReasonEndFlex' => 'int',
        'ReasonEndFlexDescription' => 'string',
        'StartDate' => 'datetime',
        'StartDateOrganization' => 'datetime',
    ];
}
