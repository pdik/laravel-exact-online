<?php

declare(strict_types=1);

namespace Pdik\ExactOnline\Entities\Sync;

use Carbon\CarbonImmutable;
use Pdik\ExactOnline\Entities\Entity;

/**
 * /api/v1/{division}/sync/Manufacturing/BillOfMaterialMaterials (GET)
 *
 * @see https://start.exactonline.nl/docs/HlpRestAPIResourcesDetails.aspx?name=SyncManufacturingBillOfMaterialMaterials
 *
 * @property int|null $Timestamp Timestamp
 * @property int|null $Backflush Indicates if this is a backflush item
 * @property int|null $CalculatorType Calculator type
 * @property float|null $CostBatch Cost batch
 * @property string|null $CostCenter Cost center
 * @property string|null $CostCenterDescription Cost center description
 * @property string|null $CostUnit Cost unit
 * @property string|null $CostUnitDescription Cost unit description
 * @property string|null $CreatorFullName Name of creator
 * @property string|null $Description Description of the material
 * @property string|null $DetailDrawing Detail drawing reference
 * @property int|null $Division Division code
 * @property string|null $ID Primary key
 * @property string|null $ItemVersion Bill of material version
 * @property int|null $LineNumber Line number
 * @property float|null $NetWeight Net weight
 * @property string|null $NetWeightUnit Net weight unit of measure
 * @property string|null $Notes Notes
 * @property string|null $PartItem Key of part item
 * @property float|null $PartItemAverageCost Item average cost available when average cost method is used
 * @property string|null $PartItemCode Part item code
 * @property float|null $PartItemCostPriceStandard Item standard cost available when standard cost method is used
 * @property string|null $PartItemDescription Part item description
 * @property float|null $Quantity Quantity of the material that ends up in the produced item
 * @property float|null $QuantityBatch Quantity of the material needed to produce the batch including the waste
 * @property string|null $RoutingStepID ID of the routing step
 * @property CarbonImmutable|null $syscreated Creation date
 * @property string|null $syscreator User ID of creator
 * @property CarbonImmutable|null $sysmodified Modified date
 * @property string|null $sysmodifier User ID of modifier
 * @property int|null $Type Material type 1 indicates material, 2 indicates byproduct
 * @property float|null $WastePercentage Waste percentage must be null or integer from 1 to 9999 (only available in Manufacturing Professional and Premium)
 */
class ManufacturingBillOfMaterialMaterial extends Entity
{
    public const string PATH = 'sync/Manufacturing/BillOfMaterialMaterials';

    public const array METHODS = ['GET'];

    public const array KEY = ['Timestamp'];

    public const ?string SCOPE = 'manufacturing-production';

    public const array TYPES = [
        'Timestamp' => 'int64',
        'Backflush' => 'int',
        'CalculatorType' => 'int',
        'CostBatch' => 'float',
        'CostCenter' => 'string',
        'CostCenterDescription' => 'string',
        'CostUnit' => 'string',
        'CostUnitDescription' => 'string',
        'CreatorFullName' => 'string',
        'Description' => 'string',
        'DetailDrawing' => 'string',
        'Division' => 'int',
        'ID' => 'guid',
        'ItemVersion' => 'guid',
        'LineNumber' => 'int',
        'NetWeight' => 'float',
        'NetWeightUnit' => 'string',
        'Notes' => 'string',
        'PartItem' => 'guid',
        'PartItemAverageCost' => 'float',
        'PartItemCode' => 'string',
        'PartItemCostPriceStandard' => 'float',
        'PartItemDescription' => 'string',
        'Quantity' => 'float',
        'QuantityBatch' => 'float',
        'RoutingStepID' => 'guid',
        'syscreated' => 'datetime',
        'syscreator' => 'guid',
        'sysmodified' => 'datetime',
        'sysmodifier' => 'guid',
        'Type' => 'int',
        'WastePercentage' => 'float',
    ];
}
