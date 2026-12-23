<?php

declare(strict_types=1);

namespace Pdik\ExactOnline\Entities\Hrm;

use Carbon\CarbonImmutable;
use Pdik\ExactOnline\Entities\Entity;

/**
 * /api/v1/{division}/hrm/AbsenceRegistrations (GET)
 *
 * @see https://start.exactonline.nl/docs/HlpRestAPIResourcesDetails.aspx?name=HRMAbsenceRegistrations
 *
 * @property string|null $ID Primary key
 * @property list<AbsenceRegistrationTransaction>|null $AbsenceRegistrationTransactions Collection of absence registration transactions
 * @property int|null $Cause Absence cause, only supported for the Netherland legislation
 * @property string|null $CauseCode Code for the absence cause, only supported for the Netherland legislation
 * @property string|null $CauseDescription Description for the absence cause, only supported for the Netherland legislation
 * @property CarbonImmutable|null $Created Creation date
 * @property string|null $Creator User ID of creator
 * @property string|null $CreatorFullName Name of creator
 * @property int|null $Division Division code
 * @property string|null $Employee Employee linked to the absence
 * @property string|null $EmployeeFullName Employee full name
 * @property int|null $EmployeeHID Numeric ID of the employee
 * @property int|null $Kind Obsolete
 * @property string|null $KindCode Obsolete
 * @property string|null $KindDescription Obsolete
 * @property CarbonImmutable|null $Modified Last modified date
 * @property string|null $Modifier User ID of modifier
 * @property string|null $ModifierFullName Name of modifier
 * @property string|null $Notes Extra information for absence
 */
class AbsenceRegistration extends Entity
{
    public const string PATH = 'hrm/AbsenceRegistrations';

    public const array METHODS = ['GET'];

    public const ?string SCOPE = 'hrm-employees';

    public const array TYPES = [
        'ID' => 'guid',
        'Cause' => 'int',
        'CauseCode' => 'string',
        'CauseDescription' => 'string',
        'Created' => 'datetime',
        'Creator' => 'guid',
        'CreatorFullName' => 'string',
        'Division' => 'int',
        'Employee' => 'guid',
        'EmployeeFullName' => 'string',
        'EmployeeHID' => 'int',
        'Kind' => 'int',
        'KindCode' => 'string',
        'KindDescription' => 'string',
        'Modified' => 'datetime',
        'Modifier' => 'guid',
        'ModifierFullName' => 'string',
        'Notes' => 'string',
    ];

    public const array RELATIONS = [
        'AbsenceRegistrationTransactions' => AbsenceRegistrationTransaction::class,
    ];
}
