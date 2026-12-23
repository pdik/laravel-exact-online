<?php

declare(strict_types=1);

namespace Pdik\ExactOnline\Entities\Manufacturing;

use Pdik\ExactOnline\Entities\Entity;

/**
 * /api/v1/{division}/manufacturing/ManufacturingSettings (GET)
 *
 * @see https://start.exactonline.nl/docs/HlpRestAPIResourcesDetails.aspx?name=ManufacturingManufacturingSettings
 *
 * @property int|null $Division This division.
 * @property int|null $InventoryMainMethod What is the division's main inventory method? Standard=3,Average=4
 * @property int|null $InventorySubMethod What is the division's sub inventory method? Perpetual=1,NonPerpetual=2,AngloSaxon=3
 * @property int|null $NegativeStockIsAllowed Does the current division allow negative stock?
 * @property int|null $SerialNumbersAreMandatory Are serial numbers mandatory in this division?
 * @property int|null $ShowBackflushMaterials This property is obsolete. Should ShopOrderMaterialPlans with Backflush=True be shown within Smart Shop Floor?
 * @property int|null $ShowSubOrderMaterials This property is obsolete. Should ShopOrderMaterialPlans linked to a SubOrder be shown within Smart Shop Floor?
 */
class ManufacturingSetting extends Entity
{
    public const string PATH = 'manufacturing/ManufacturingSettings';

    public const array METHODS = ['GET'];

    public const array KEY = ['Division'];

    public const ?string SCOPE = 'manufacturing-production';

    public const array TYPES = [
        'Division' => 'int',
        'InventoryMainMethod' => 'int',
        'InventorySubMethod' => 'int',
        'NegativeStockIsAllowed' => 'int',
        'SerialNumbersAreMandatory' => 'int',
        'ShowBackflushMaterials' => 'int',
        'ShowSubOrderMaterials' => 'int',
    ];
}
