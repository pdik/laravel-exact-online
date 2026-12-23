<?php

declare(strict_types=1);

namespace Pdik\ExactOnline\Entities\Project;

use Carbon\CarbonImmutable;
use Pdik\ExactOnline\Entities\Entity;

/**
 * /api/v1/{division}/project/TimeCorrections (GET, POST, PUT, DELETE)
 *
 * @see https://start.exactonline.nl/docs/HlpRestAPIResourcesDetails.aspx?name=ProjectTimeCorrections
 *
 * @property string|null $ID Primary key
 * @property CarbonImmutable|null $Created Date and time when the time correction was created
 * @property string|null $Creator ID of user that created the time correction
 * @property string|null $CreatorFullName Full name of user that created the time correction
 * @property int|null $Division Division code
 * @property CarbonImmutable|null $Modified Last modified date of time correction
 * @property string|null $Modifier ID of user that modified the time correction
 * @property string|null $ModifierFullName Full name of user that modified the time correction
 * @property string|null $Notes Notes of time correction for providing additional information
 * @property string|null $OriginalEntryId Reference to the time entry that this corrects for
 * @property float|null $Quantity Quantity has to be negative value. E.g.: If original quantity is 10 and the correct quantity is 4, this quantity is -6
 */
class TimeCorrection extends Entity
{
    public const string PATH = 'project/TimeCorrections';

    public const array METHODS = ['GET', 'POST', 'PUT', 'DELETE'];

    public const ?string SCOPE = 'projects-billing';

    public const array TYPES = [
        'ID' => 'guid',
        'Created' => 'datetime',
        'Creator' => 'guid',
        'CreatorFullName' => 'string',
        'Division' => 'int',
        'Modified' => 'datetime',
        'Modifier' => 'guid',
        'ModifierFullName' => 'string',
        'Notes' => 'string',
        'OriginalEntryId' => 'guid',
        'Quantity' => 'float',
    ];

    public const array READ_ONLY = [
        'Created',
        'Creator',
        'CreatorFullName',
        'Division',
        'Modified',
        'Modifier',
        'ModifierFullName',
    ];

    public const array CREATE_ONLY = [
        'ID',
    ];
}
