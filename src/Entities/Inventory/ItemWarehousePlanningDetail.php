<?php

declare(strict_types=1);

namespace Pdik\ExactOnline\Entities\Inventory;

use Carbon\CarbonImmutable;
use Pdik\ExactOnline\Entities\Entity;

/**
 * /api/v1/{division}/inventory/ItemWarehousePlanningDetails (GET)
 *
 * @see https://start.exactonline.nl/docs/HlpRestAPIResourcesDetails.aspx?name=InventoryItemWarehousePlanningDetails
 *
 * @property string|null $ID Primary key
 * @property string|null $Item ID of item
 * @property string|null $ItemCode Code of item
 * @property string|null $ItemDescription Description of item
 * @property CarbonImmutable|null $PlannedDate Date which quantity in stock is planned to change
 * @property float|null $PlannedQuantity Amount by which quantity in stock is planned to change
 * @property string|null $PlanningSourceDescription Human readable description of the PlanningSource (translated to user's language) - Examples: Purchase Order, Sales Order, Shop Order, etc.
 * @property string|null $PlanningSourceID ID of the PlanningSource
 * @property int|null $PlanningSourceLineNumber Line number of the PlanningSource if the PlanningSourceType supports line numbers
 * @property int|null $PlanningSourceNumber Human readable number of the PlanningSource - Examples: Shop order number '201600001' or Sales order number '2016020001'
 * @property string|null $PlanningSourceUrl REST API URL of this specific PlanningSource and PlanningSourceID (Assembly orders and warehouse transfers not supported over REST)
 * @property int|null $PlanningType Type of the PlanningSource - 120=GoodsDelivery, 124=WarehouseTransferDelivery, 130=GoodsReceipt, 134=WarehouseTransferReceipt, 140=ShopOrder...
 * @property string|null $PlanningTypeDescription Human readable description of the PlanningSourceType (translated to user's language) - Examples: 'Shop order stock receipt' or 'Goods delive...
 * @property string|null $Warehouse ID of warehouse
 * @property string|null $WarehouseCode Code of warehouse
 * @property string|null $WarehouseDescription Description of warehouse
 */
class ItemWarehousePlanningDetail extends Entity
{
    public const string PATH = 'inventory/ItemWarehousePlanningDetails';

    public const array METHODS = ['GET'];

    public const ?string SCOPE = 'logistics-inventory';

    public const array TYPES = [
        'ID' => 'guid',
        'Item' => 'guid',
        'ItemCode' => 'string',
        'ItemDescription' => 'string',
        'PlannedDate' => 'datetime',
        'PlannedQuantity' => 'float',
        'PlanningSourceDescription' => 'string',
        'PlanningSourceID' => 'guid',
        'PlanningSourceLineNumber' => 'int',
        'PlanningSourceNumber' => 'int',
        'PlanningSourceUrl' => 'string',
        'PlanningType' => 'int',
        'PlanningTypeDescription' => 'string',
        'Warehouse' => 'guid',
        'WarehouseCode' => 'string',
        'WarehouseDescription' => 'string',
    ];
}
