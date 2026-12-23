<?php

declare(strict_types=1);

namespace Pdik\ExactOnline\Entities\Read;

use Carbon\CarbonImmutable;
use Pdik\ExactOnline\Entities\Entity;

/**
 * /api/v1/{division}/read/payroll/EmploymentContractFlexPhasesOnFocusDate (GET)
 *
 * @see https://start.exactonline.nl/docs/HlpRestAPIResourcesDetails.aspx?name=ReadPayrollEmploymentContractFlexPhasesOnFocusDate
 *
 * @property int|null $Code Code used to declare employment contract flex phase code to the Dutch Tax Authority
 * @property string|null $Description Flexible employment contract phase description
 * @property CarbonImmutable|null $EndDate End date of the employment contract flex phase
 * @property int|null $ID Primary key
 * @property CarbonImmutable|null $StartDate Start date of the employment contract flex phase
 */
class PayrollEmploymentContractFlexPhasesOnFocusDate extends Entity
{
    public const string PATH = 'read/payroll/EmploymentContractFlexPhasesOnFocusDate';

    public const array METHODS = ['GET'];

    public const array KEY = [];

    public const ?string SCOPE = 'hrm-payroll';

    public const array TYPES = [
        'Code' => 'int',
        'Description' => 'string',
        'EndDate' => 'datetime',
        'ID' => 'int',
        'StartDate' => 'datetime',
    ];
}
