<?php

declare(strict_types=1);

namespace Pdik\ExactOnline\Entities\Payroll;

use Carbon\CarbonImmutable;
use Pdik\ExactOnline\Entities\Entity;

/**
 * /api/v1/beta/{division}/payroll/EmploymentConditionGroups (GET) [beta]
 *
 * @see https://start.exactonline.nl/docs/HlpRestAPIResourcesDetails.aspx?name=PayrollEmploymentConditionGroups
 *
 * @property string|null $ID Primary key
 * @property string|null $CLACodeTaxOffice CLA code tax office
 * @property string|null $CLACodeTaxOfficeDescription CLA code tax office description
 * @property string|null $Code Code
 * @property CarbonImmutable|null $Created Created
 * @property string|null $Creator Creator
 * @property string|null $CreatorFullName Creator full name
 * @property string|null $Description Description
 * @property int|null $Division Division
 * @property CarbonImmutable|null $EndDate End date
 * @property float|null $HoursPerWeek Hours per week
 * @property CarbonImmutable|null $Modified Modified
 * @property string|null $Modifier Modifier
 * @property string|null $ModifierFullName Modifier full name
 * @property string|null $SBICode SBI code
 * @property string|null $SBICodeDescription SBI code description
 * @property CarbonImmutable|null $StartDate Start date
 */
class EmploymentConditionGroup extends Entity
{
    public const string PATH = 'payroll/EmploymentConditionGroups';

    public const array METHODS = ['GET'];

    public const ?string SCOPE = 'hrm-payroll';

    public const bool BETA = true;

    public const string PREFIX = 'beta/{division}/';

    public const array TYPES = [
        'ID' => 'guid',
        'CLACodeTaxOffice' => 'string',
        'CLACodeTaxOfficeDescription' => 'string',
        'Code' => 'string',
        'Created' => 'datetime',
        'Creator' => 'guid',
        'CreatorFullName' => 'string',
        'Description' => 'string',
        'Division' => 'int',
        'EndDate' => 'datetime',
        'HoursPerWeek' => 'float',
        'Modified' => 'datetime',
        'Modifier' => 'guid',
        'ModifierFullName' => 'string',
        'SBICode' => 'string',
        'SBICodeDescription' => 'string',
        'StartDate' => 'datetime',
    ];
}
