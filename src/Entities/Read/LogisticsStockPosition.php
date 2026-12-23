<?php

declare(strict_types=1);

namespace Pdik\ExactOnline\Entities\Read;

use Pdik\ExactOnline\Entities\Entity;

/**
 * /api/v1/{division}/read/logistics/StockPosition (GET)
 *
 * @see https://start.exactonline.nl/docs/HlpRestAPIResourcesDetails.aspx?name=ReadLogisticsStockPosition
 *
 * @property float|null $FreeStock Quantity of available stock
 * @property float|null $InStock Number of items in stock
 * @property string|null $ItemId Primary key, Item
 * @property float|null $PlanningIn Number of items that are planned to come in
 * @property float|null $PlanningOut Number of items that are planned to go out
 * @property float|null $ProjectedStock The quantity of stock projected given all planned future stock changes
 * @property float|null $ReservedStock Stock stored in the warehouse that is already reserved
 */
class LogisticsStockPosition extends Entity
{
    public const string PATH = 'read/logistics/StockPosition';

    public const array METHODS = ['GET'];

    public const array KEY = [];

    public const ?string SCOPE = 'logistics-inventory';

    public const bool WEBHOOK = true;

    public const array TYPES = [
        'FreeStock' => 'float',
        'InStock' => 'float',
        'ItemId' => 'guid',
        'PlanningIn' => 'float',
        'PlanningOut' => 'float',
        'ProjectedStock' => 'float',
        'ReservedStock' => 'float',
    ];
}
