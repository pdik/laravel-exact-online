<?php

declare(strict_types=1);

namespace Pdik\ExactOnline\Entities\Payroll;

use Carbon\CarbonImmutable;
use Pdik\ExactOnline\Entities\Entity;

/**
 * /api/v1/{division}/payroll/TaxEmploymentEndFlexCodes (GET)
 *
 * @see https://start.exactonline.nl/docs/HlpRestAPIResourcesDetails.aspx?name=PayrollTaxEmploymentEndFlexCodes
 *
 * @property string|null $ID Primary key
 * @property string|null $Code Code of flexible employment end reason
 * @property CarbonImmutable|null $Created Creation date
 * @property string|null $Creator User ID of creator
 * @property string|null $CreatorFullName Name of creator
 * @property string|null $Description Description of flexible employment end reason
 * @property CarbonImmutable|null $EndDate Date until which the flexible employment end reason is allowed
 * @property CarbonImmutable|null $Modified Last modified date
 * @property string|null $Modifier User ID of modifier
 * @property string|null $ModifierFullName Name of modifier
 * @property CarbonImmutable|null $StartDate Date as of which the flexible employment end reason is allowed
 */
class TaxEmploymentEndFlexCode extends Entity
{
    public const string PATH = 'payroll/TaxEmploymentEndFlexCodes';

    public const array METHODS = ['GET'];

    public const ?string SCOPE = 'hrm-payroll';

    public const array TYPES = [
        'ID' => 'guid',
        'Code' => 'string',
        'Created' => 'datetime',
        'Creator' => 'guid',
        'CreatorFullName' => 'string',
        'Description' => 'string',
        'EndDate' => 'datetime',
        'Modified' => 'datetime',
        'Modifier' => 'guid',
        'ModifierFullName' => 'string',
        'StartDate' => 'datetime',
    ];
}
