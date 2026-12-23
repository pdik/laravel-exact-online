<?php

declare(strict_types=1);

namespace Pdik\ExactOnline\Entities\Hrm;

use Carbon\CarbonImmutable;
use Pdik\ExactOnline\Entities\Entity;

/**
 * /api/v1/{division}/hrm/JobTitles (GET)
 *
 * @see https://start.exactonline.nl/docs/HlpRestAPIResourcesDetails.aspx?name=HRMJobTitles
 *
 * @property string|null $ID Primary key
 * @property string|null $Code Job title code
 * @property CarbonImmutable|null $Created Creation date
 * @property string|null $Creator User ID of creator
 * @property string|null $CreatorFullName Name of creator
 * @property string|null $Description Job title description
 * @property int|null $Division Division code
 * @property string|null $JobCode Reference job code
 * @property string|null $JobGroup Group this job title belongs to
 * @property string|null $JobGroupCode Job group code
 * @property string|null $JobGroupDescription Job group description
 * @property int|null $JobLevelFrom Job title represents job level from
 * @property int|null $JobLevelTo Job title represents job level to
 * @property CarbonImmutable|null $Modified Last modified date
 * @property string|null $Modifier User ID of modifier
 * @property string|null $ModifierFullName Name of modifier
 * @property string|null $Notes Explanation or extra information can be stored in the notes
 */
class JobTitle extends Entity
{
    public const string PATH = 'hrm/JobTitles';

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
        'JobCode' => 'string',
        'JobGroup' => 'guid',
        'JobGroupCode' => 'string',
        'JobGroupDescription' => 'string',
        'JobLevelFrom' => 'int',
        'JobLevelTo' => 'int',
        'Modified' => 'datetime',
        'Modifier' => 'guid',
        'ModifierFullName' => 'string',
        'Notes' => 'string',
    ];
}
