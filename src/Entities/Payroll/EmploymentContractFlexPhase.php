<?php

declare(strict_types=1);

namespace Pdik\ExactOnline\Entities\Payroll;

use Pdik\ExactOnline\Entities\Entity;

/**
 * /api/v1/{division}/payroll/EmploymentContractFlexPhases (GET)
 *
 * @see https://start.exactonline.nl/docs/HlpRestAPIResourcesDetails.aspx?name=PayrollEmploymentContractFlexPhases
 *
 * @property int|null $ID Primary key
 * @property string|null $Description Flexible employment contract phase description
 */
class EmploymentContractFlexPhase extends Entity
{
    public const string PATH = 'payroll/EmploymentContractFlexPhases';

    public const array METHODS = ['GET'];

    public const ?string SCOPE = 'hrm-payroll';

    public const array TYPES = [
        'ID' => 'int',
        'Description' => 'string',
    ];
}
