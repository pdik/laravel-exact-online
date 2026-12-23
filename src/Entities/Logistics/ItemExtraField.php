<?php

declare(strict_types=1);

namespace Pdik\ExactOnline\Entities\Logistics;

use Carbon\CarbonImmutable;
use Pdik\ExactOnline\Entities\Entity;

/**
 * /api/v1/{division}/logistics/ItemExtraField (PUT)
 *
 * @see https://start.exactonline.nl/docs/HlpRestAPIResourcesDetails.aspx?name=LogisticsItemExtraField
 *
 * @property string|null $ItemID Item Identidy
 * @property string|null $Description Description of the free field
 * @property CarbonImmutable|null $Modified Item last modified date
 * @property int|null $Number Used to determine the unique free field name as FreeField{Number}, first of all this is used for the external communication
 * @property string|null $Value The value stored in the free field
 */
class ItemExtraField extends Entity
{
    public const string PATH = 'logistics/ItemExtraField';

    public const array METHODS = ['PUT'];

    public const array KEY = ['ItemID'];

    public const ?string SCOPE = 'logistics-items';

    public const array TYPES = [
        'ItemID' => 'guid',
        'Description' => 'string',
        'Modified' => 'datetime',
        'Number' => 'int',
        'Value' => 'string',
    ];

    public const array READ_ONLY = [
        'ItemID',
        'Description',
        'Modified',
    ];
}
