<?php

declare(strict_types=1);

namespace Pdik\ExactOnline\Entities\Project;

use Carbon\CarbonImmutable;
use Pdik\ExactOnline\Entities\Entity;

/**
 * /api/v1/{division}/project/EmploymentInternalRates (GET)
 *
 * @see https://start.exactonline.nl/docs/HlpRestAPIResourcesDetails.aspx?name=ProjectEmploymentInternalRates
 *
 * @property string|null $ID ID of internal rate
 * @property CarbonImmutable|null $Created Date and time when the internal rates was created
 * @property string|null $Creator ID of user that created the internal rate
 * @property string|null $CreatorFullName Full name of user that created the record
 * @property int|null $Division Division code
 * @property string|null $Employee ID of employee that linked to the internal rate
 * @property string|null $EmployeeFullName Name of employee that linked to the internal rate
 * @property int|null $EmployeeHID Employee number that linked to the internal rate
 * @property string|null $Employment ID of employment that linked to the internal rate
 * @property int|null $EmploymentHID Employement number that linked to the internal rate
 * @property CarbonImmutable|null $EndDate End date of internal rate
 * @property float|null $InternalRate Amount of internal rate
 * @property CarbonImmutable|null $Modified Last modified date of internal rate
 * @property string|null $Modifier ID of user that modified the internal rate
 * @property string|null $ModifierFullName Full name of user that modified the internal rate
 * @property CarbonImmutable|null $StartDate Start date of internal rate
 */
class EmploymentInternalRate extends Entity
{
    public const string PATH = 'project/EmploymentInternalRates';

    public const array METHODS = ['GET'];

    public const ?string SCOPE = 'projects-billing';

    public const array TYPES = [
        'ID' => 'guid',
        'Created' => 'datetime',
        'Creator' => 'guid',
        'CreatorFullName' => 'string',
        'Division' => 'int',
        'Employee' => 'guid',
        'EmployeeFullName' => 'string',
        'EmployeeHID' => 'int',
        'Employment' => 'guid',
        'EmploymentHID' => 'int',
        'EndDate' => 'datetime',
        'InternalRate' => 'float',
        'Modified' => 'datetime',
        'Modifier' => 'guid',
        'ModifierFullName' => 'string',
        'StartDate' => 'datetime',
    ];
}
