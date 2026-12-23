<?php

declare(strict_types=1);

namespace Pdik\ExactOnline\Entities\Payroll;

use Pdik\ExactOnline\Entities\Entity;

/**
 * /api/v1/{division}/payroll/EmploymentEndReasons (GET)
 *
 * @see https://start.exactonline.nl/docs/HlpRestAPIResourcesDetails.aspx?name=PayrollEmploymentEndReasons
 *
 * @property int|null $ID Primary key
 * @property string|null $Description Employment end reason description
 */
class EmploymentEndReason extends Entity
{
    public const string PATH = 'payroll/EmploymentEndReasons';

    public const array METHODS = ['GET'];

    public const ?string SCOPE = 'hrm-payroll';

    public const array TYPES = [
        'ID' => 'int',
        'Description' => 'string',
    ];
}
