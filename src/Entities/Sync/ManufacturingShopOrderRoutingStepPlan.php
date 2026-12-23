<?php

declare(strict_types=1);

namespace Pdik\ExactOnline\Entities\Sync;

use Carbon\CarbonImmutable;
use Pdik\ExactOnline\Entities\Entity;

/**
 * /api/v1/{division}/sync/Manufacturing/ShopOrderRoutingStepPlans (GET)
 *
 * @see https://start.exactonline.nl/docs/HlpRestAPIResourcesDetails.aspx?name=SyncManufacturingShopOrderRoutingStepPlans
 *
 * @property int|null $Timestamp Timestamp
 * @property string|null $Account Reference to Account providing the Outsourced item
 * @property string|null $AccountName Account name
 * @property string|null $AccountNumber Account number
 * @property float|null $AttendedPercentage Attended Percentage
 * @property int|null $Backflush Indicates if this is a backflush step
 * @property float|null $CostPerItem Total cost / Shop order planned quantity
 * @property CarbonImmutable|null $Created Creation date
 * @property string|null $Creator User ID of creator
 * @property string|null $CreatorFullName Name of creator
 * @property string|null $Description Description of the operation
 * @property int|null $Division Division code
 * @property float|null $EfficiencyPercentage Efficiency Percentage
 * @property int|null $FactorType Conversion factor type between Shop order Item and Subcontract purchase Unit
 * @property string|null $ID Primary key
 * @property string|null $ItemRoutingStep Reference to BillOfMaterialRoutings
 * @property int|null $LineNumber Sequential order of the operation
 * @property CarbonImmutable|null $Modified Last modified date
 * @property string|null $Modifier User ID of modifier
 * @property string|null $ModifierFullName Name of modifier
 * @property string|null $Notes Notes
 * @property string|null $Operation Reference to Operations
 * @property string|null $OperationCode Code of the routing step operation
 * @property string|null $OperationDescription Description of the operation step
 * @property string|null $OperationResource Reference to OperationResources
 * @property CarbonImmutable|null $PlannedEndDate Planned end date
 * @property float|null $PlannedRunHours Planned run hours
 * @property float|null $PlannedSetupHours Planned setup hours
 * @property CarbonImmutable|null $PlannedStartDate Planned start date
 * @property float|null $PlannedTotalHours Setup hours + Run hours
 * @property string|null $PurchaseUnit Reference to Units
 * @property float|null $PurchaseUnitFactor Purchase Unit Factor
 * @property float|null $PurchaseUnitPriceFC Purchase Unit Price in the currency of the transaction
 * @property float|null $PurchaseUnitQuantity Purchase unit quantity of the plan
 * @property int|null $RoutingStepType Reference to RoutingStepTypes
 * @property float|null $Run Used in conjunction with RunMethod, and EfficiencyPercentage to determine PlannedRunHours
 * @property int|null $RunMethod Reference to OperationMethod
 * @property string|null $RunMethodDescription Description of RunMethod
 * @property float|null $Setup Used in conjunction with SetupCount and Setup Unit to determine PlannedSetupHours
 * @property string|null $SetupUnit Reference to TimeUnits
 * @property string|null $ShopOrder Reference to Shop orders
 * @property int|null $Status Reference to OperationStatus
 * @property string|null $StatusDescription Description of Status
 * @property int|null $SubcontractedLeadDays Subcontracted lead days
 * @property float|null $TotalCostDC Total cost of the routing line
 * @property string|null $Workcenter Reference to Workcenters
 * @property string|null $WorkcenterCode Workcenter code
 * @property string|null $WorkcenterDescription Workcenter description
 */
class ManufacturingShopOrderRoutingStepPlan extends Entity
{
    public const string PATH = 'sync/Manufacturing/ShopOrderRoutingStepPlans';

    public const array METHODS = ['GET'];

    public const array KEY = ['Timestamp'];

    public const ?string SCOPE = 'manufacturing-shopfloor';

    public const array TYPES = [
        'Timestamp' => 'int64',
        'Account' => 'guid',
        'AccountName' => 'string',
        'AccountNumber' => 'string',
        'AttendedPercentage' => 'float',
        'Backflush' => 'int',
        'CostPerItem' => 'float',
        'Created' => 'datetime',
        'Creator' => 'guid',
        'CreatorFullName' => 'string',
        'Description' => 'string',
        'Division' => 'int',
        'EfficiencyPercentage' => 'float',
        'FactorType' => 'int',
        'ID' => 'guid',
        'ItemRoutingStep' => 'guid',
        'LineNumber' => 'int',
        'Modified' => 'datetime',
        'Modifier' => 'guid',
        'ModifierFullName' => 'string',
        'Notes' => 'string',
        'Operation' => 'guid',
        'OperationCode' => 'string',
        'OperationDescription' => 'string',
        'OperationResource' => 'guid',
        'PlannedEndDate' => 'datetime',
        'PlannedRunHours' => 'float',
        'PlannedSetupHours' => 'float',
        'PlannedStartDate' => 'datetime',
        'PlannedTotalHours' => 'float',
        'PurchaseUnit' => 'string',
        'PurchaseUnitFactor' => 'float',
        'PurchaseUnitPriceFC' => 'float',
        'PurchaseUnitQuantity' => 'float',
        'RoutingStepType' => 'int',
        'Run' => 'float',
        'RunMethod' => 'int',
        'RunMethodDescription' => 'string',
        'Setup' => 'float',
        'SetupUnit' => 'string',
        'ShopOrder' => 'guid',
        'Status' => 'int',
        'StatusDescription' => 'string',
        'SubcontractedLeadDays' => 'int',
        'TotalCostDC' => 'float',
        'Workcenter' => 'guid',
        'WorkcenterCode' => 'string',
        'WorkcenterDescription' => 'string',
    ];
}
