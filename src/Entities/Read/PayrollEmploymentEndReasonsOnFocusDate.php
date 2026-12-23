<?php

declare(strict_types=1);

namespace Pdik\ExactOnline\Entities\Read;

use Carbon\CarbonImmutable;
use Pdik\ExactOnline\Entities\Entity;

/**
 * /api/v1/{division}/read/payroll/EmploymentEndReasonsOnFocusDate (GET)
 *
 * @see https://start.exactonline.nl/docs/HlpRestAPIResourcesDetails.aspx?name=ReadPayrollEmploymentEndReasonsOnFocusDate
 *
 * @property string|null $Code Code used to declare the employment end reason to the Dutch Tax Authority
 * @property string|null $Description Employment end reason description
 * @property CarbonImmutable|null $EndDate End date of the employment end reason
 * @property int|null $ID Primary key
 * @property CarbonImmutable|null $StartDate Start date of the employment end reason
 */
class PayrollEmploymentEndReasonsOnFocusDate extends Entity
{
    public const string PATH = 'read/payroll/EmploymentEndReasonsOnFocusDate';

    public const array METHODS = ['GET'];

    public const array KEY = [];

    public const ?string SCOPE = 'hrm-payroll';

    public const array TYPES = [
        'Code' => 'string',
        'Description' => 'string',
        'EndDate' => 'datetime',
        'ID' => 'int',
        'StartDate' => 'datetime',
    ];
}
