<?php

declare(strict_types=1);

namespace Pdik\ExactOnline\Entities\Sync;

use Carbon\CarbonImmutable;
use Pdik\ExactOnline\Entities\Entity;
use Pdik\ExactOnline\Entities\Hrm\AbsenceRegistrationTransaction;

/**
 * /api/v1/{division}/sync/HRM/AbsenceRegistrations (GET)
 *
 * @see https://start.exactonline.nl/docs/HlpRestAPIResourcesDetails.aspx?name=SyncHRMAbsenceRegistrations
 *
 * @property int|null $Timestamp Timestamp
 * @property list<AbsenceRegistrationTransaction>|null $AbsenceRegistrationTransactions Collection of absence registration transactions
 * @property int|null $Cause Absence cause, only supported for the Dutch legislation
 * @property string|null $CauseCode Code for the absence cause, only supported for the Dutch legislation
 * @property string|null $CauseDescription Description for the absence cause, only supported for the Dutch legislation
 * @property CarbonImmutable|null $Created Creation date
 * @property string|null $Creator User ID of creator
 * @property string|null $CreatorFullName Name of creator
 * @property int|null $Division Division code
 * @property string|null $Employee Employee linked to the absence
 * @property string|null $EmployeeFullName Employee full name
 * @property int|null $EmployeeHID Numeric ID of the employee
 * @property string|null $ID Primary key
 * @property int|null $Kind Obsolete
 * @property string|null $KindCode Obsolete
 * @property string|null $KindDescription Obsolete
 * @property CarbonImmutable|null $Modified Last modified date
 * @property string|null $Modifier User ID of modifier
 * @property string|null $ModifierFullName Name of modifier
 * @property string|null $Notes Extra information for absence
 */
class HrmAbsenceRegistration extends Entity
{
    public const string PATH = 'sync/HRM/AbsenceRegistrations';

    public const array METHODS = ['GET'];

    public const array KEY = ['Timestamp'];

    public const ?string SCOPE = 'hrm-employees';

    public const array TYPES = [
        'Timestamp' => 'int64',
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
        'ID' => 'guid',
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
