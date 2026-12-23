<?php

declare(strict_types=1);

namespace Pdik\ExactOnline\Entities\Hrm;

use Carbon\CarbonImmutable;
use Pdik\ExactOnline\Entities\Entity;

/**
 * /api/v1/{division}/hrm/JobGroups (GET)
 *
 * @see https://start.exactonline.nl/docs/HlpRestAPIResourcesDetails.aspx?name=HRMJobGroups
 *
 * @property string|null $ID Primary key
 * @property string|null $Code Job group code
 * @property CarbonImmutable|null $Created Creation date
 * @property string|null $Creator User ID of creator
 * @property string|null $CreatorFullName Name of creator
 * @property string|null $Description Job group description
 * @property int|null $Division Division code
 * @property CarbonImmutable|null $Modified Last modified date
 * @property string|null $Modifier User ID of modifier
 * @property string|null $ModifierFullName Name of modifier
 * @property string|null $Notes Explanation or extra information can be stored in the notes
 */
class JobGroup extends Entity
{
    public const string PATH = 'hrm/JobGroups';

    public const array METHODS = ['GET'];

    public const ?string SCOPE = 'hrm-employees';

    public const array TYPES = [
        'ID' => 'guid',
        'Code' => 'string',
        'Created' => 'datetime',
        'Creator' => 'guid',
        'CreatorFullName' => 'string',
        'Description' => 'string',
        'Division' => 'int',
        'Modified' => 'datetime',
        'Modifier' => 'guid',
        'ModifierFullName' => 'string',
        'Notes' => 'string',
    ];
}
