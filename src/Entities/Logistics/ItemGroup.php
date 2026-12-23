<?php

declare(strict_types=1);

namespace Pdik\ExactOnline\Entities\Logistics;

use Carbon\CarbonImmutable;
use Pdik\ExactOnline\Entities\Entity;

/**
 * /api/v1/{division}/logistics/ItemGroups (GET)
 *
 * @see https://start.exactonline.nl/docs/HlpRestAPIResourcesDetails.aspx?name=LogisticsItemGroups
 *
 * @property string|null $ID A guid that is the unique identifier of the item group
 * @property string|null $Code Code of the item group
 * @property CarbonImmutable|null $Created Creation date
 * @property string|null $Creator User ID of creator
 * @property string|null $CreatorFullName Name of creator
 * @property string|null $Description Description of the item group
 * @property int|null $Division Division code
 * @property string|null $GLCosts GL account on which the costs of items of this group will be booked
 * @property string|null $GLCostsCode Code of GLCosts
 * @property string|null $GLCostsDescription Description of GLCosts
 * @property string|null $GLPurchaseAccount GL Purchase account for purchase invoicing according to (non-) perpetual inventory method
 * @property string|null $GLPurchaseAccountCode Code of GLPurchase
 * @property string|null $GLPurchaseAccountDescription Description of GLPurchaseAccount
 * @property string|null $GLPurchasePriceDifference GL account that will be used for the 'Standard cost price' valuation method to balance the difference between purchase price and cost price
 * @property string|null $GLPurchasePriceDifferenceCode Code of GLPurchasePriceDifference
 * @property string|null $GLPurchasePriceDifferenceDescr Description of GLPurchasePriceDifference
 * @property string|null $GLRevenue GL account on which the revenue for items of this group will be booked
 * @property string|null $GLRevenueCode Code of GLRevenue
 * @property string|null $GLRevenueDescription Description of GLRevenue
 * @property string|null $GLStock GL account on which stock entries will be booked for items of this group
 * @property string|null $GLStockCode Code of GLStock
 * @property string|null $GLStockDescription Description of GLStock
 * @property string|null $GLStockVariance GL stock variance account for perpetual inventory
 * @property string|null $GLStockVarianceCode Code of GLStockVariance
 * @property string|null $GLStockVarianceDescription Description of GLStockVariance
 * @property int|null $IsDefault Indicates if this is the default item group that will be assigned when a new item is created
 * @property CarbonImmutable|null $Modified Last modified date
 * @property string|null $Modifier User ID of modifier
 * @property string|null $ModifierFullName Name of modifier
 * @property string|null $Notes Notes
 */
class ItemGroup extends Entity
{
    public const string PATH = 'logistics/ItemGroups';

    public const array METHODS = ['GET'];

    public const ?string SCOPE = 'logistics-items';

    public const array TYPES = [
        'ID' => 'guid',
        'Code' => 'string',
        'Created' => 'datetime',
        'Creator' => 'guid',
        'CreatorFullName' => 'string',
        'Description' => 'string',
        'Division' => 'int',
        'GLCosts' => 'guid',
        'GLCostsCode' => 'string',
        'GLCostsDescription' => 'string',
        'GLPurchaseAccount' => 'guid',
        'GLPurchaseAccountCode' => 'string',
        'GLPurchaseAccountDescription' => 'string',
        'GLPurchasePriceDifference' => 'guid',
        'GLPurchasePriceDifferenceCode' => 'string',
        'GLPurchasePriceDifferenceDescr' => 'string',
        'GLRevenue' => 'guid',
        'GLRevenueCode' => 'string',
        'GLRevenueDescription' => 'string',
        'GLStock' => 'guid',
        'GLStockCode' => 'string',
        'GLStockDescription' => 'string',
        'GLStockVariance' => 'guid',
        'GLStockVarianceCode' => 'string',
        'GLStockVarianceDescription' => 'string',
        'IsDefault' => 'int',
        'Modified' => 'datetime',
        'Modifier' => 'guid',
        'ModifierFullName' => 'string',
        'Notes' => 'string',
    ];
}
