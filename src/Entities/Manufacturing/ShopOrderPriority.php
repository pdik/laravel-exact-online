<?php

declare(strict_types=1);

namespace Pdik\ExactOnline\Entities\Manufacturing;

use Pdik\ExactOnline\Entities\Entity;

/**
 * /api/v1/{division}/manufacturing/ShopOrderPriorities (GET, PUT)
 *
 * @see https://start.exactonline.nl/docs/HlpRestAPIResourcesDetails.aspx?name=ManufacturingShopOrderPriorities
 *
 * @property string|null $ID Primary key
 * @property int|null $Division
 * @property int|null $Mode 10 : Automatic, 20:Manual, 30:Expedited
 * @property int|null $Priority Priority of the shop order
 * @property string|null $ShopOrder
 */
class ShopOrderPriority extends Entity
{
    public const string PATH = 'manufacturing/ShopOrderPriorities';

    public const array METHODS = ['GET', 'PUT'];

    public const ?string SCOPE = 'manufacturing-shopfloor';

    public const array TYPES = [
        'ID' => 'guid',
        'Division' => 'int',
        'Mode' => 'int',
        'Priority' => 'int',
        'ShopOrder' => 'guid',
    ];

    public const array REQUIRED = [
        'Mode',
    ];

    public const array READ_ONLY = [
        'ID',
        'Division',
        'ShopOrder',
    ];
}
