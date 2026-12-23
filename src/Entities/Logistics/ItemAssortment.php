<?php

declare(strict_types=1);

namespace Pdik\ExactOnline\Entities\Logistics;

use Pdik\ExactOnline\Entities\Entity;

/**
 * /api/v1/{division}/logistics/ItemAssortment (GET)
 *
 * @see https://start.exactonline.nl/docs/HlpRestAPIResourcesDetails.aspx?name=LogisticsItemAssortment
 *
 * @property string|null $ID ID of ItemAssortment
 * @property int|null $Code Code of ItemAssortment
 * @property string|null $Description Description of ItemAssortment
 * @property int|null $Division Division
 * @property list<ItemAssortmentProperty>|null $Properties Properties of this ItemAssortment
 */
class ItemAssortment extends Entity
{
    public const string PATH = 'logistics/ItemAssortment';

    public const array METHODS = ['GET'];

    public const ?string SCOPE = 'logistics-items';

    public const array TYPES = [
        'ID' => 'guid',
        'Code' => 'int',
        'Description' => 'string',
        'Division' => 'int',
    ];

    public const array RELATIONS = [
        'Properties' => ItemAssortmentProperty::class,
    ];
}
