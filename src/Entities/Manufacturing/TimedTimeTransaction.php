<?php

declare(strict_types=1);

namespace Pdik\ExactOnline\Entities\Manufacturing;

use Carbon\CarbonImmutable;
use Pdik\ExactOnline\Entities\Entity;

/**
 * /api/v1/{division}/manufacturing/TimedTimeTransactions (GET, POST, PUT, DELETE)
 *
 * @see https://start.exactonline.nl/docs/HlpRestAPIResourcesDetails.aspx?name=ManufacturingTimedTimeTransactions
 *
 * @property string|null $ID Primary key
 * @property CarbonImmutable|null $Created Creation date
 * @property string|null $Creator User ID of creator
 * @property string|null $CreatorFullName Name of creator
 * @property int|null $Division Division code
 * @property string|null $Employee ID of employee
 * @property string|null $EmployeeFullName Name of employee
 * @property CarbonImmutable|null $EndTime Time that operation was stopped
 * @property int|null $IsOperationFinished Is the operation finished?
 * @property float|null $LaborHours Adjustable labor hours
 * @property float|null $MachineHours Adjustable machine hours
 * @property CarbonImmutable|null $Modified Modified date
 * @property string|null $Modifier User ID of modifier
 * @property string|null $ModifierFullName Name of modifier
 * @property string|null $Notes Notes - viewable in data collection
 * @property string|null $Operation ID of operation
 * @property string|null $OperationCode Code of operation
 * @property string|null $OperationDescription Description of operation
 * @property float|null $PercentComplete Percentage of operation completed within time period
 * @property float|null $ProducedQuantity Quantity of make item produced within time period
 * @property string|null $ProductionArea Production area of the work center
 * @property string|null $ProductionAreaCode Code of production area of the work center
 * @property string|null $ProductionAreaDescription Description of production area of the work center
 * @property string|null $ShopOrder ID of shop order
 * @property string|null $ShopOrderDescription Description of shop order
 * @property int|null $ShopOrderNumber Number of shop order
 * @property string|null $ShopOrderRoutingStepPlan Shop order routing step where work occurred
 * @property string|null $ShopOrderRoutingStepPlanDescription Description of the routing step plan
 * @property float|null $ShopOrderRoutingStepPlanRemainingRunHours Remaining planned run hours of the routing step plan
 * @property float|null $ShopOrderRoutingStepPlanRemainingSetupHours Remaining planned setup hours of the routing step plan
 * @property int|null $Source Source of the timed time transaction
 * @property CarbonImmutable|null $StartTime Time that operation was started
 * @property int|null $Status Status of the timed time transaction
 * @property int|null $Type Type of the timed time transaction: Setup = 10, Run = 20
 * @property string|null $Workcenter Work center where work occurred
 * @property string|null $WorkcenterCode Code of the work center
 * @property string|null $WorkcenterDescription Description of the work center
 */
class TimedTimeTransaction extends Entity
{
    public const string PATH = 'manufacturing/TimedTimeTransactions';

    public const array METHODS = ['GET', 'POST', 'PUT', 'DELETE'];

    public const ?string SCOPE = 'manufacturing-shopfloor';

    public const array TYPES = [
        'ID' => 'guid',
        'Created' => 'datetime',
        'Creator' => 'guid',
        'CreatorFullName' => 'string',
        'Division' => 'int',
        'Employee' => 'guid',
        'EmployeeFullName' => 'string',
        'EndTime' => 'datetime',
        'IsOperationFinished' => 'int',
        'LaborHours' => 'float',
        'MachineHours' => 'float',
        'Modified' => 'datetime',
        'Modifier' => 'guid',
        'ModifierFullName' => 'string',
        'Notes' => 'string',
        'Operation' => 'guid',
        'OperationCode' => 'string',
        'OperationDescription' => 'string',
        'PercentComplete' => 'float',
        'ProducedQuantity' => 'float',
        'ProductionArea' => 'guid',
        'ProductionAreaCode' => 'string',
        'ProductionAreaDescription' => 'string',
        'ShopOrder' => 'guid',
        'ShopOrderDescription' => 'string',
        'ShopOrderNumber' => 'int',
        'ShopOrderRoutingStepPlan' => 'guid',
        'ShopOrderRoutingStepPlanDescription' => 'string',
        'ShopOrderRoutingStepPlanRemainingRunHours' => 'float',
        'ShopOrderRoutingStepPlanRemainingSetupHours' => 'float',
        'Source' => 'int',
        'StartTime' => 'datetime',
        'Status' => 'int',
        'Type' => 'int',
        'Workcenter' => 'guid',
        'WorkcenterCode' => 'string',
        'WorkcenterDescription' => 'string',
    ];

    public const array REQUIRED = [
        'Employee',
        'ShopOrderRoutingStepPlan',
    ];

    public const array READ_ONLY = [
        'Created',
        'Creator',
        'CreatorFullName',
        'Division',
        'EmployeeFullName',
        'Modified',
        'Modifier',
        'ModifierFullName',
        'Operation',
        'OperationCode',
        'OperationDescription',
        'ShopOrder',
        'ShopOrderDescription',
        'ShopOrderNumber',
        'ShopOrderRoutingStepPlanDescription',
        'WorkcenterCode',
        'WorkcenterDescription',
    ];

    public const array CREATE_ONLY = [
        'ID',
    ];
}
