<?php

declare(strict_types=1);

namespace Pdik\ExactOnline\Entities\Hrm;

use Carbon\CarbonImmutable;
use Pdik\ExactOnline\Entities\Entity;

/**
 * /api/v1/{division}/hrm/DivisionClasses (GET)
 *
 * @see https://start.exactonline.nl/docs/HlpRestAPIResourcesDetails.aspx?name=HRMDivisionClasses
 *
 * @property string|null $ID Primary key
 * @property string|null $ClassNameCustomer Classification customer ID
 * @property string|null $ClassNameDescription Related classification description
 * @property string|null $ClassNameID Related classification ID
 * @property string|null $Code Property code
 * @property CarbonImmutable|null $Created Creation date
 * @property string|null $Creator User ID of creator
 * @property string|null $CreatorFullName Name of creator
 * @property string|null $Description Property description
 * @property int|null $DescriptionTermID Property description term ID
 * @property CarbonImmutable|null $Modified Last modified date
 * @property string|null $Modifier User ID of modifier
 * @property string|null $ModifierFullName Name of modifier
 * @property int|null $SequenceNr Related classification sequence number
 */
class DivisionClass extends Entity
{
    public const string PATH = 'hrm/DivisionClasses';

    public const array METHODS = ['GET'];

    public const ?string SCOPE = 'organization-administration';

    public const array TYPES = [
        'ID' => 'guid',
        'ClassNameCustomer' => 'guid',
        'ClassNameDescription' => 'string',
        'ClassNameID' => 'guid',
        'Code' => 'string',
        'Created' => 'datetime',
        'Creator' => 'guid',
        'CreatorFullName' => 'string',
        'Description' => 'string',
        'DescriptionTermID' => 'int',
        'Modified' => 'datetime',
        'Modifier' => 'guid',
        'ModifierFullName' => 'string',
        'SequenceNr' => 'int',
    ];
}
