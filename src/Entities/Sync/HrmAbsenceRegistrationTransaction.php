<?php

declare(strict_types=1);

namespace Pdik\ExactOnline\Entities\Sync;

use Carbon\CarbonImmutable;
use Pdik\ExactOnline\Entities\Entity;

/**
 * /api/v1/{division}/sync/HRM/AbsenceRegistrationTransactions (GET)
 *
 * @see https://start.exactonline.nl/docs/HlpRestAPIResourcesDetails.aspx?name=SyncHRMAbsenceRegistrationTransactions
 *
 * @property int|null $Timestamp Timestamp
 * @property string|null $AbsenceRegistration Reference key to Absence Registration
 * @property CarbonImmutable|null $Created Creation date
 * @property string|null $Creator User ID of creator
 * @property string|null $CreatorFullName Name of creator
 * @property int|null $Division Division code
 * @property CarbonImmutable|null $EndTime End time on the last day of absence stored as DateTime, and the date should be ignored
 * @property CarbonImmutable|null $ExpectedEndDate Expected end date of absence
 * @property float|null $Hours Differentiation of absence hours of the absence registration transaction between previous and current status
 * @property float|null $HoursFirstDay Hours of absence on the first day
 * @property float|null $HoursLastDay Hours of absence on the last day
 * @property string|null $ID Primary key
 * @property CarbonImmutable|null $Modified Last modified date
 * @property string|null $Modifier User ID of modifier
 * @property string|null $ModifierFullName Name of modifier
 * @property string|null $Notes Extra information for absence
 * @property CarbonImmutable|null $NotificationMoment Notification moment of absence
 * @property float|null $PercentageDisablement Percentage disablement
 * @property CarbonImmutable|null $StartDate Start date of absence
 * @property CarbonImmutable|null $StartTime Start time on the first day of absence stored as DateTime, and the date should be ignored
 * @property int|null $Status Status of absence, 0 = Open, 1 = Recovered
 */
class HrmAbsenceRegistrationTransaction extends Entity
{
    public const string PATH = 'sync/HRM/AbsenceRegistrationTransactions';

    public const array METHODS = ['GET'];

    public const array KEY = ['Timestamp'];

    public const ?string SCOPE = 'hrm-employees';

    public const array TYPES = [
        'Timestamp' => 'int64',
        'AbsenceRegistration' => 'guid',
        'Created' => 'datetime',
        'Creator' => 'guid',
        'CreatorFullName' => 'string',
        'Division' => 'int',
        'EndTime' => 'datetime',
        'ExpectedEndDate' => 'datetime',
        'Hours' => 'float',
        'HoursFirstDay' => 'float',
        'HoursLastDay' => 'float',
        'ID' => 'guid',
        'Modified' => 'datetime',
        'Modifier' => 'guid',
        'ModifierFullName' => 'string',
        'Notes' => 'string',
        'NotificationMoment' => 'datetime',
        'PercentageDisablement' => 'float',
        'StartDate' => 'datetime',
        'StartTime' => 'datetime',
        'Status' => 'int',
    ];
}
