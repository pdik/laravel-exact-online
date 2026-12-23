<?php

declare(strict_types=1);

namespace Pdik\ExactOnline\Entities\Hrm;

use Carbon\CarbonImmutable;
use Pdik\ExactOnline\Entities\Entity;

/**
 * /api/v1/{division}/hrm/DivisionClassNames (GET)
 *
 * @see https://start.exactonline.nl/docs/HlpRestAPIResourcesDetails.aspx?name=HRMDivisionClassNames
 *
 * @property string|null $ID Primary key
 * @property CarbonImmutable|null $Created Creation date
 * @property string|null $Creator User ID of creator
 * @property string|null $CreatorFullName Name of creator
 * @property string|null $Customer ID of customer
 * @property string|null $Description Description of classification
 * @property int|null $DescriptionTermID Term ID of the classification
 * @property CarbonImmutable|null $Modified Last modified date
 * @property string|null $Modifier User ID of modifier
 * @property string|null $ModifierFullName Name of modifier
 * @property int|null $SequenceNr Sequence number
 */
class DivisionClassName extends Entity
{
    public const string PATH = 'hrm/DivisionClassNames';

    public const array METHODS = ['GET'];

    public const ?string SCOPE = 'organization-administration';

    public const array TYPES = [
        'ID' => 'guid',
        'Created' => 'datetime',
        'Creator' => 'guid',
        'CreatorFullName' => 'string',
        'Customer' => 'guid',
        'Description' => 'string',
        'DescriptionTermID' => 'int',
        'Modified' => 'datetime',
        'Modifier' => 'guid',
        'ModifierFullName' => 'string',
        'SequenceNr' => 'int',
    ];
}
