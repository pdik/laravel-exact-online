<?php

declare(strict_types=1);

namespace Pdik\ExactOnline\Entities\Manufacturing;

use Carbon\CarbonImmutable;
use Pdik\ExactOnline\Entities\Entity;

/**
 * /api/v1/{division}/manufacturing/ShopOrderMaterialPlans (GET, POST, PUT, DELETE)
 *
 * @see https://start.exactonline.nl/docs/HlpRestAPIResourcesDetails.aspx?name=ManufacturingShopOrderMaterialPlans
 *
 * @property string|null $ID Primary key
 * @property int|null $Backflush Indicates if this is a backflush step
 * @property string|null $Barcode Barcode of the item (numeric string)
 * @property int|null $CalculatorType Calculator type
 * @property CarbonImmutable|null $Created Creation date
 * @property string|null $Creator User ID of creator
 * @property string|null $CreatorFullName Name of creator
 * @property string|null $Description Description of the material
 * @property string|null $DetailDrawing Detail drawing reference
 * @property int|null $Division Division code
 * @property string|null $Item Reference to Items table
 * @property string|null $ItemCode Item Code (material)
 * @property string|null $ItemDescription Description of Item (material)
 * @property string|null $ItemPictureUrl URL of the material item's picture
 * @property int|null $LineNumber Line number
 * @property CarbonImmutable|null $Modified Last modified date
 * @property string|null $Modifier User ID of modifier
 * @property string|null $ModifierFullName Name of modifier
 * @property string|null $Notes Line notes
 * @property float|null $PlannedAmountFC Planned amount in the currency of the transaction
 * @property CarbonImmutable|null $PlannedDate Date that the material is required.
 * @property float|null $PlannedPriceFC Planned price of the material
 * @property float|null $PlannedQuantity Intended total planned quantity of the material including waste
 * @property float|null $PlannedQuantityFactor Intended quantity of the material per unit excluding waste
 * @property string|null $RoutingStepID ID of the routing step.
 * @property string|null $ShopOrder Reference to ShopOrders table
 * @property int|null $Status Line status: 5 = Draft, 10 = Open, 20 = On order, 25 = Partial, 30 = Finished
 * @property string|null $StatusDescription Description of Status
 * @property int|null $Type Type: 1 = Material, 2 = By-product
 * @property string|null $Unit Unit
 * @property string|null $UnitDescription Unit description
 * @property float|null $WastePercentage Waste percentage must be null or integer from 1 to 9999 (only available in Manufacturing Professional and Premium)
 */
class ShopOrderMaterialPlan extends Entity
{
    public const string PATH = 'manufacturing/ShopOrderMaterialPlans';

    public const array METHODS = ['GET', 'POST', 'PUT', 'DELETE'];

    public const ?string SCOPE = 'manufacturing-shopfloor';

    public const array TYPES = [
        'ID' => 'guid',
        'Backflush' => 'int',
        'Barcode' => 'string',
        'CalculatorType' => 'int',
        'Created' => 'datetime',
        'Creator' => 'guid',
        'CreatorFullName' => 'string',
        'Description' => 'string',
        'DetailDrawing' => 'string',
        'Division' => 'int',
        'Item' => 'guid',
        'ItemCode' => 'string',
        'ItemDescription' => 'string',
        'ItemPictureUrl' => 'string',
        'LineNumber' => 'int',
        'Modified' => 'datetime',
        'Modifier' => 'guid',
        'ModifierFullName' => 'string',
        'Notes' => 'string',
        'PlannedAmountFC' => 'float',
        'PlannedDate' => 'datetime',
        'PlannedPriceFC' => 'float',
        'PlannedQuantity' => 'float',
        'PlannedQuantityFactor' => 'float',
        'RoutingStepID' => 'guid',
        'ShopOrder' => 'guid',
        'Status' => 'int',
        'StatusDescription' => 'string',
        'Type' => 'int',
        'Unit' => 'string',
        'UnitDescription' => 'string',
        'WastePercentage' => 'float',
    ];

    public const array REQUIRED = [
        'Item',
        'ShopOrder',
    ];

    public const array READ_ONLY = [
        'Barcode',
        'Created',
        'Creator',
        'CreatorFullName',
        'Division',
        'ItemCode',
        'ItemDescription',
        'ItemPictureUrl',
        'Modified',
        'Modifier',
        'ModifierFullName',
        'StatusDescription',
        'Unit',
        'UnitDescription',
    ];

    public const array CREATE_ONLY = [
        'ID',
    ];
}
