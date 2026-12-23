<?php

declare(strict_types=1);

namespace Pdik\ExactOnline\Entities\Manufacturing;

use Carbon\CarbonImmutable;
use Pdik\ExactOnline\Entities\Entity;

/**
 * /api/v1/{division}/manufacturing/ShopOrderMaterialPlanDetails (GET)
 *
 * @see https://start.exactonline.nl/docs/HlpRestAPIResourcesDetails.aspx?name=ManufacturingShopOrderMaterialPlanDetails
 *
 * @property string|null $ID Primary key
 * @property int|null $Backflush Indicates if this is a backflush step
 * @property string|null $Barcode Barcode of the item (numeric string)
 * @property mixed $Calculator The calculator associated with this material plan
 * @property int|null $CalculatorType Calculator type
 * @property CarbonImmutable|null $Created Creation date
 * @property string|null $Creator User ID of creator
 * @property string|null $CreatorFullName Name of creator
 * @property string|null $DefaultItemStorageLocation Default storage location of the item
 * @property string|null $DefaultItemStorageLocationCode Code of the default storage location of the item
 * @property string|null $DefaultItemStorageLocationDescription Description of the default storage location of the item
 * @property int|null $DefaultItemStorageLocationSequenceNumber Sequence number of the default storage location of the item (Premium Only)
 * @property string|null $Description Description of the material
 * @property string|null $DetailDrawing Detail drawing reference
 * @property int|null $Division Division code
 * @property int|null $IsBatch Does the material plan's item use batch numbers
 * @property int|null $IsFractionAllowedItem Indicates if fractions (for example 0.35) are allowed for quantities of this item
 * @property int|null $IsSerial Does the material plan's item use serial numbers
 * @property float|null $IssuedQuantity Material plan issued quantity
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
 * @property float|null $PlannedIn Number of items that are planned to come in
 * @property float|null $PlannedOut Number of items that are planned to go out
 * @property float|null $PlannedPriceFC Planned price of the material
 * @property float|null $PlannedQuantity Intended total planned quantity of the material including waste
 * @property float|null $PlannedQuantityFactor Intended quantity of the material per unit excluding waste
 * @property float|null $RemainingQuantity Material plan remaining quantity
 * @property string|null $RoutingStepID ID of the routing step.
 * @property string|null $ShopOrder Reference to ShopOrders table
 * @property int|null $ShopOrderNumber Shop order number
 * @property int|null $Status Line status: 5 = Draft, 10 = Open, 20 = On order, 25 = Partial, 30 = Finished
 * @property string|null $StatusDescription Description of Status
 * @property float|null $Stock Number of items in stock
 * @property mixed $StockLocations Collection of Manufacturing stock locations
 * @property string|null $SubShopOrder ID of the shop order linked to this material
 * @property int|null $SubShopOrderNumber Number of the shop order linked to this material
 * @property int|null $Type Type: 1 = Material, 2 = By-product
 * @property string|null $Unit Unit
 * @property string|null $UnitDescription Unit description
 * @property string|null $Warehouse Shop order warehouse
 * @property float|null $WastePercentage Waste percentage must be null or integer from 1 to 9999 (only available in Manufacturing Professional and Premium)
 */
class ShopOrderMaterialPlanDetail extends Entity
{
    public const string PATH = 'manufacturing/ShopOrderMaterialPlanDetails';

    public const array METHODS = ['GET'];

    public const ?string SCOPE = 'manufacturing-shopfloor';

    public const array TYPES = [
        'ID' => 'guid',
        'Backflush' => 'int',
        'Barcode' => 'string',
        'Calculator' => 'mixed',
        'CalculatorType' => 'int',
        'Created' => 'datetime',
        'Creator' => 'guid',
        'CreatorFullName' => 'string',
        'DefaultItemStorageLocation' => 'guid',
        'DefaultItemStorageLocationCode' => 'string',
        'DefaultItemStorageLocationDescription' => 'string',
        'DefaultItemStorageLocationSequenceNumber' => 'int',
        'Description' => 'string',
        'DetailDrawing' => 'string',
        'Division' => 'int',
        'IsBatch' => 'int',
        'IsFractionAllowedItem' => 'int',
        'IsSerial' => 'int',
        'IssuedQuantity' => 'float',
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
        'PlannedIn' => 'float',
        'PlannedOut' => 'float',
        'PlannedPriceFC' => 'float',
        'PlannedQuantity' => 'float',
        'PlannedQuantityFactor' => 'float',
        'RemainingQuantity' => 'float',
        'RoutingStepID' => 'guid',
        'ShopOrder' => 'guid',
        'ShopOrderNumber' => 'int',
        'Status' => 'int',
        'StatusDescription' => 'string',
        'Stock' => 'float',
        'StockLocations' => 'mixed',
        'SubShopOrder' => 'guid',
        'SubShopOrderNumber' => 'int',
        'Type' => 'int',
        'Unit' => 'string',
        'UnitDescription' => 'string',
        'Warehouse' => 'guid',
        'WastePercentage' => 'float',
    ];
}
