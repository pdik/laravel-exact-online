<?php

declare(strict_types=1);

namespace Pdik\ExactOnline\Entities\Logistics;

use Pdik\ExactOnline\Entities\Entity;

/**
 * /api/v1/{division}/logistics/ItemAssortmentProperty (GET)
 *
 * @see https://start.exactonline.nl/docs/HlpRestAPIResourcesDetails.aspx?name=LogisticsItemAssortmentProperty
 *
 * @property string|null $ID ID of Property
 * @property string|null $Code Code of Property
 * @property string|null $Description Description of Property
 * @property int|null $Division Division
 * @property int|null $ItemAssortmentCode Code of ItemAssortment
 */
class ItemAssortmentProperty extends Entity
{
    public const string PATH = 'logistics/ItemAssortmentProperty';

    public const array METHODS = ['GET'];

    public const ?string SCOPE = 'logistics-items';

    public const array TYPES = [
        'ID' => 'guid',
        'Code' => 'string',
        'Description' => 'string',
        'Division' => 'int',
        'ItemAssortmentCode' => 'int',
    ];
}
