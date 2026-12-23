<?php

declare(strict_types=1);

namespace Pdik\ExactOnline\Entities\Read;

use Carbon\CarbonImmutable;
use Pdik\ExactOnline\Entities\Entity;

/**
 * /api/v1/{division}/read/manufacturing/StartedTimedTimeTransactions (GET)
 *
 * @see https://start.exactonline.nl/docs/HlpRestAPIResourcesDetails.aspx?name=ReadManufacturingStartedTimedTimeTransactions
 *
 * @property string|null $ID Primary key
 * @property CarbonImmutable|null $Created Creation date
 * @property string|null $Creator User ID of creator
 * @property string|null $CreatorFullName Name of creator
 * @property string|null $CustomerCode Customer code
 * @property int|null $CustomerCount Count of customers
 * @property string|null $CustomerName Customer name
 * @property int|null $DataType Type of data returned by query - for internal use
 * @property int|null $Division Division code
 * @property string|null $Employee ID of employee
 * @property CarbonImmutable|null $EndTime Time that operation was stopped
 * @property bool|null $IsFractionAllowedItem Is fraction allowed item
 * @property int|null $IsOperationFinished Is the operation finished?
 * @property string|null $Item Shop order make item
 * @property string|null $ItemCode Make item code
 * @property string|null $ItemPictureUrl Url to retrieve the item
 * @property string|null $ItemUnit Make item unit
 * @property float|null $LaborHours Adjustable labor hours
 * @property float|null $MachineHours Adjustable machine hours
 * @property CarbonImmutable|null $Modified Modified date
 * @property string|null $Modifier User ID of modifier
 * @property string|null $ModifierFullName Name of modifier
 * @property string|null $Notes Notes - viewable in data collection
 * @property string|null $Operation Routing step operation
 * @property string|null $OperationCode Routing step operation code
 * @property float|null $PercentComplete Percentage of operation completed within time period
 * @property float|null $ProducedQuantity Quantity of make item produced within time period
 * @property string|null $Project Project ID of the shop order
 * @property string|null $ProjectCode Project code of the shop order
 * @property string|null $ProjectDescription Project description of the shop order
 * @property int|null $SalesOrderCount Count of Sales order
 * @property int|null $SalesOrderLineNumber Sales order line number
 * @property int|null $SalesOrderNumber Sales order number
 * @property string|null $ShopOrder Shop order
 * @property string|null $ShopOrderDescription Description of the shop order
 * @property int|null $ShopOrderNumber Shop order number
 * @property float|null $ShopOrderPlannedQuantity Shop order planned quantity
 * @property string|null $ShopOrderRoutingStepPlan Shop order routing step where work occurred
 * @property float|null $ShopOrderRoutingStepPlanAttendedPercentage Percentage of time attended on the routing step plan
 * @property string|null $ShopOrderRoutingStepPlanDescription Description of the routing step plan
 * @property int|null $Source Source of the timed time transaction
 * @property CarbonImmutable|null $StartTime Time that operation was started
 * @property int|null $Status Status of the timed time transaction
 * @property int|null $Type Type of the timed time transaction: Setup = 10, Run = 20
 * @property string|null $Warehouse ID of warehouse where shop order is finished
 * @property string|null $Workcenter Work center where work occurred
 * @property string|null $WorkcenterCode Work center code
 * @property string|null $WorkcenterDescription Description of the work center
 */
class ManufacturingStartedTimedTimeTransaction extends Entity
{
    public const string PATH = 'read/manufacturing/StartedTimedTimeTransactions';

    public const array METHODS = ['GET'];

    public const ?string SCOPE = 'manufacturing-production';

    public const array TYPES = [
        'ID' => 'guid',
        'Created' => 'datetime',
        'Creator' => 'guid',
        'CreatorFullName' => 'string',
        'CustomerCode' => 'string',
        'CustomerCount' => 'int',
        'CustomerName' => 'string',
        'DataType' => 'int',
        'Division' => 'int',
        'Employee' => 'guid',
        'EndTime' => 'datetime',
        'IsFractionAllowedItem' => 'bool',
        'IsOperationFinished' => 'int',
        'Item' => 'guid',
        'ItemCode' => 'string',
        'ItemPictureUrl' => 'string',
        'ItemUnit' => 'string',
        'LaborHours' => 'float',
        'MachineHours' => 'float',
        'Modified' => 'datetime',
        'Modifier' => 'guid',
        'ModifierFullName' => 'string',
        'Notes' => 'string',
        'Operation' => 'guid',
        'OperationCode' => 'string',
        'PercentComplete' => 'float',
        'ProducedQuantity' => 'float',
        'Project' => 'guid',
        'ProjectCode' => 'string',
        'ProjectDescription' => 'string',
        'SalesOrderCount' => 'int',
        'SalesOrderLineNumber' => 'int',
        'SalesOrderNumber' => 'int',
        'ShopOrder' => 'guid',
        'ShopOrderDescription' => 'string',
        'ShopOrderNumber' => 'int',
        'ShopOrderPlannedQuantity' => 'float',
        'ShopOrderRoutingStepPlan' => 'guid',
        'ShopOrderRoutingStepPlanAttendedPercentage' => 'float',
        'ShopOrderRoutingStepPlanDescription' => 'string',
        'Source' => 'int',
        'StartTime' => 'datetime',
        'Status' => 'int',
        'Type' => 'int',
        'Warehouse' => 'guid',
        'Workcenter' => 'guid',
        'WorkcenterCode' => 'string',
        'WorkcenterDescription' => 'string',
    ];
}
