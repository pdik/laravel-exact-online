<?php

declare(strict_types=1);

namespace Pdik\ExactOnline\Entities\Sync;

use Carbon\CarbonImmutable;
use Pdik\ExactOnline\Entities\Entity;

/**
 * /api/v1/{division}/sync/Payroll/EmploymentCLAs (GET)
 *
 * @see https://start.exactonline.nl/docs/HlpRestAPIResourcesDetails.aspx?name=SyncPayrollEmploymentCLAs
 *
 * @property int|null $Timestamp Timestamp
 * @property CarbonImmutable|null $Created Creation date
 * @property string|null $Creator User ID of creator
 * @property string|null $CreatorFullName Name of creator
 * @property int|null $Division Division code
 * @property string|null $Employee Employee ID
 * @property string|null $EmployeeFullName Employee full name
 * @property int|null $EmployeeHID Employee number
 * @property string|null $Employment Employment ID
 * @property int|null $EmploymentNumber Employment number
 * @property CarbonImmutable|null $EndDate EmploymentCLA end date
 * @property string|null $ID Primary key
 * @property CarbonImmutable|null $Modified Last modified date
 * @property string|null $Modifier User ID of modifier
 * @property string|null $ModifierFullName Name of modifier
 * @property string|null $PayrollComponentGroup Employment conditions group ID
 * @property string|null $PayrollComponentGroupDescription Employment conditions group description
 * @property CarbonImmutable|null $StartDate Employment CLA start date. By default the value of this property will be the first day of next month of previous Employment CLA start date
 */
class PayrollEmploymentCLA extends Entity
{
    public const string PATH = 'sync/Payroll/EmploymentCLAs';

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
        'Employment' => 'guid',
        'EmploymentNumber' => 'int',
        'EndDate' => 'datetime',
        'ID' => 'guid',
        'Modified' => 'datetime',
        'Modifier' => 'guid',
        'ModifierFullName' => 'string',
        'PayrollComponentGroup' => 'guid',
        'PayrollComponentGroupDescription' => 'string',
        'StartDate' => 'datetime',
    ];
}
