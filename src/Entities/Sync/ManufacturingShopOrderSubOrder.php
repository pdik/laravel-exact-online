<?php

declare(strict_types=1);

namespace Pdik\ExactOnline\Entities\Sync;

use Carbon\CarbonImmutable;
use Pdik\ExactOnline\Entities\Entity;

/**
 * /api/v1/{division}/sync/Manufacturing/ShopOrderSubOrders (GET)
 *
 * @see https://start.exactonline.nl/docs/HlpRestAPIResourcesDetails.aspx?name=SyncManufacturingShopOrderSubOrders
 *
 * @property int|null $Timestamp Timestamp
 * @property CarbonImmutable|null $Created Creation date
 * @property string|null $Creator User ID of creator
 * @property string|null $CreatorFullName Name of creator
 * @property int|null $Division Division code
 * @property string|null $ID Primary key
 * @property int|null $Level Level of the sub shop order within the shop order structure
 * @property CarbonImmutable|null $Modified Last modified date
 * @property string|null $Modifier User ID of modifier
 * @property string|null $ModifierFullName Name of modifier
 * @property string|null $ShopOrder Reference to ShopOrders for the current shop order
 * @property string|null $ShopOrderMain Reference to ShopOrders for main shop order
 * @property int|null $ShopOrderMainNumber Number of main shop order
 * @property string|null $ShopOrderMaterialPlan Reference to ShopOrderMaterialPlans
 * @property int|null $ShopOrderNumber Number of the current shop order
 * @property string|null $ShopOrderParent Reference to ShopOrders for parent shop order
 * @property int|null $ShopOrderParentNumber Number of parent shop order
 */
class ManufacturingShopOrderSubOrder extends Entity
{
    public const string PATH = 'sync/Manufacturing/ShopOrderSubOrders';

    public const array METHODS = ['GET'];

    public const array KEY = ['Timestamp'];

    public const ?string SCOPE = 'manufacturing-shopfloor';

    public const array TYPES = [
        'Timestamp' => 'int64',
        'Created' => 'datetime',
        'Creator' => 'guid',
        'CreatorFullName' => 'string',
        'Division' => 'int',
        'ID' => 'guid',
        'Level' => 'int',
        'Modified' => 'datetime',
        'Modifier' => 'guid',
        'ModifierFullName' => 'string',
        'ShopOrder' => 'guid',
        'ShopOrderMain' => 'guid',
        'ShopOrderMainNumber' => 'int',
        'ShopOrderMaterialPlan' => 'guid',
        'ShopOrderNumber' => 'int',
        'ShopOrderParent' => 'guid',
        'ShopOrderParentNumber' => 'int',
    ];
}
