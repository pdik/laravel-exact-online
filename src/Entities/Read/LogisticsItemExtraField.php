<?php

declare(strict_types=1);

namespace Pdik\ExactOnline\Entities\Read;

use Carbon\CarbonImmutable;
use Pdik\ExactOnline\Entities\Entity;

/**
 * /api/v1/{division}/read/logistics/ItemExtraField (GET)
 *
 * @see https://start.exactonline.nl/docs/HlpRestAPIResourcesDetails.aspx?name=ReadLogisticsItemExtraField
 *
 * @property string|null $Description Description of the free field
 * @property string|null $ItemID Item Identidy
 * @property CarbonImmutable|null $Modified Item last modified date
 * @property int|null $Number Used to determine the unique free field name as FreeField{Number}, first of all this is used for the external communication
 * @property string|null $Value The value stored in the free field
 */
class LogisticsItemExtraField extends Entity
{
    public const string PATH = 'read/logistics/ItemExtraField';

    public const array METHODS = ['GET'];

    public const array KEY = [];

    public const ?string SCOPE = 'logistics-items';

    public const array TYPES = [
        'Description' => 'string',
        'ItemID' => 'guid',
        'Modified' => 'datetime',
        'Number' => 'int',
        'Value' => 'string',
    ];
}
