<?php

declare(strict_types=1);

namespace Pdik\ExactOnline\Entities\Manufacturing;

use Carbon\CarbonImmutable;
use Pdik\ExactOnline\Entities\Entity;

/**
 * /api/v1/{division}/manufacturing/BillOfMaterialRoutings (GET, POST, PUT, DELETE)
 *
 * @see https://start.exactonline.nl/docs/HlpRestAPIResourcesDetails.aspx?name=ManufacturingBillOfMaterialRoutings
 *
 * @property string|null $ID Primary key
 * @property string|null $Account Reference to Account providing the Outsourced item
 * @property float|null $AttendedPercentage Attended Percentage
 * @property int|null $Backflush Indicates if this is a backflush step
 * @property float|null $CostPerItem Total cost / Batch quantity
 * @property string|null $CreatedBy User ID of creator
 * @property CarbonImmutable|null $CreatedDate Creation date
 * @property string|null $CreatorFullName Name of creator
 * @property string|null $Currency Currency
 * @property int|null $Division Division code
 * @property float|null $EfficiencyPercentage Efficiency Percentage
 * @property int|null $FactorType Conversion factor type between produced item and Subcontract purchase Unit
 * @property float|null $GeneralBurden General Burden
 * @property string|null $Item Reference to Items
 * @property string|null $ItemVersion Reference to Item versions
 * @property int|null $LineNumber Sequential order of the operation
 * @property float|null $MachineBurden Machine Burden
 * @property string|null $ModifiedBy User ID of modifier
 * @property CarbonImmutable|null $ModifiedDate Modification date
 * @property string|null $ModifierFullName Name of modifier
 * @property string|null $Notes Notes
 * @property string|null $Operation Reference to Operations
 * @property string|null $OperationDescription Description of the operation step
 * @property string|null $OperationResource Reference to OperationResources
 * @property string|null $PurchaseUnit Reference to Units
 * @property float|null $PurchaseUnitFactor Purchase Unit Factor
 * @property float|null $PurchaseUnitPriceFC Purchase Unit Price in the currency of the transaction
 * @property float|null $PurchaseUnitQuantity Purchase unit quantity of the plan
 * @property float|null $RateFC Rate FC
 * @property string|null $ResourceDescription Resource Description
 * @property int|null $RoutingStepType Reference to RoutingStepTypes (10-Work center, 20-Supplier)
 * @property float|null $Run Used in conjunction with RunMethod, and EfficiencyPercentage to determine PlannedRunHours
 * @property float|null $RunLabor Run Labor
 * @property float|null $RunLaborBurden Run Labor Burden
 * @property int|null $RunMethod Reference to OperationMethod (10-Fixed Hours, 20-Fixed Minutes, 25-Fixed Days, 30-Hours/Item, 40-Minutes/Item, 50-Seconds/Item, 60-Items/Hou...
 * @property float|null $Setup Used in conjunction with SetupCount and Setup Unit to determine PlannedSetupHours
 * @property float|null $SetupLabor Setup Labor
 * @property float|null $SetupLaborBurden Setup Labor Burden
 * @property string|null $SetupUnit Reference to TimeUnits
 * @property int|null $SubcontractedLeadDays Subcontracted lead days
 * @property float|null $TotalCostDC Total cost of the routing line
 * @property string|null $Workcenter Reference to Workcenters
 */
class BillOfMaterialRouting extends Entity
{
    public const string PATH = 'manufacturing/BillOfMaterialRoutings';

    public const array METHODS = ['GET', 'POST', 'PUT', 'DELETE'];

    public const ?string SCOPE = 'manufacturing-production';

    public const array TYPES = [
        'ID' => 'guid',
        'Account' => 'guid',
        'AttendedPercentage' => 'float',
        'Backflush' => 'int',
        'CostPerItem' => 'float',
        'CreatedBy' => 'guid',
        'CreatedDate' => 'datetime',
        'CreatorFullName' => 'string',
        'Currency' => 'string',
        'Division' => 'int',
        'EfficiencyPercentage' => 'float',
        'FactorType' => 'int',
        'GeneralBurden' => 'float',
        'Item' => 'guid',
        'ItemVersion' => 'guid',
        'LineNumber' => 'int',
        'MachineBurden' => 'float',
        'ModifiedBy' => 'guid',
        'ModifiedDate' => 'datetime',
        'ModifierFullName' => 'string',
        'Notes' => 'string',
        'Operation' => 'guid',
        'OperationDescription' => 'string',
        'OperationResource' => 'guid',
        'PurchaseUnit' => 'string',
        'PurchaseUnitFactor' => 'float',
        'PurchaseUnitPriceFC' => 'float',
        'PurchaseUnitQuantity' => 'float',
        'RateFC' => 'float',
        'ResourceDescription' => 'string',
        'RoutingStepType' => 'int',
        'Run' => 'float',
        'RunLabor' => 'float',
        'RunLaborBurden' => 'float',
        'RunMethod' => 'int',
        'Setup' => 'float',
        'SetupLabor' => 'float',
        'SetupLaborBurden' => 'float',
        'SetupUnit' => 'string',
        'SubcontractedLeadDays' => 'int',
        'TotalCostDC' => 'float',
        'Workcenter' => 'guid',
    ];

    public const array REQUIRED = [
        'ItemVersion',
        'Operation',
    ];

    public const array READ_ONLY = [
        'Account',
        'CostPerItem',
        'CreatedBy',
        'CreatedDate',
        'CreatorFullName',
        'Currency',
        'Division',
        'GeneralBurden',
        'Item',
        'LineNumber',
        'MachineBurden',
        'ModifiedBy',
        'ModifiedDate',
        'ModifierFullName',
        'PurchaseUnitQuantity',
        'RateFC',
        'ResourceDescription',
        'RoutingStepType',
        'RunLabor',
        'RunLaborBurden',
        'SetupLabor',
        'SetupLaborBurden',
        'SetupUnit',
        'TotalCostDC',
        'Workcenter',
    ];

    public const array CREATE_ONLY = [
        'ID',
    ];
}
