<?php

declare(strict_types=1);

namespace Pdik\ExactOnline\Entities\Read;

use Carbon\CarbonImmutable;
use Pdik\ExactOnline\Entities\Entity;

/**
 * /api/v1/{division}/read/manufacturing/RecentTimeTransactions (GET)
 *
 * @see https://start.exactonline.nl/docs/HlpRestAPIResourcesDetails.aspx?name=ReadManufacturingRecentTimeTransactions
 *
 * @property string|null $ID Primary key
 * @property string|null $CustomerCode Customer code
 * @property int|null $CustomerCount Count of customers
 * @property string|null $CustomerName Customer name
 * @property int|null $DataType Type of data returned by query - for internal use
 * @property CarbonImmutable|null $Date Date of time entry
 * @property string|null $Employee ID of employee
 * @property CarbonImmutable|null $EndTime Time that operation was stopped
 * @property int|null $HourStatus Hour Status of the time transaction: Rejected = 2, Submitted = 10, Approved = 20
 * @property int|null $IsFractionAllowedItem Is fraction allowed item
 * @property int|null $IsOperationFinished Is the operation finished?
 * @property string|null $Item Shop order make item
 * @property string|null $ItemCode Make item code
 * @property string|null $ItemPictureUrl Url to retrieve the item
 * @property string|null $ItemUnit Make item unit
 * @property float|null $LaborHours Adjustable labor hours
 * @property float|null $MachineHours Adjustable machine hours
 * @property CarbonImmutable|null $Modified Modified date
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
 * @property string|null $ShopOrderDescription Shop order description
 * @property int|null $ShopOrderNumber Shop order number
 * @property float|null $ShopOrderPlannedQuantity Shop order planned quantity
 * @property string|null $ShopOrderRoutingStepPlan Shop order routing step where work occurred
 * @property float|null $ShopOrderRoutingStepPlanAttendedPercentage Percentage of time attended on the routing step plan
 * @property string|null $ShopOrderRoutingStepPlanDescription Description of the shop order routing step where work occurred
 * @property CarbonImmutable|null $StartTime Time that operation was started
 * @property int|null $Status Status of the time transaction
 * @property int|null $Type Type of the time transaction: Setup = 10, Run = 20
 * @property string|null $Warehouse ID of warehouse where shop order is finished
 * @property string|null $Workcenter Work center where work occurred
 * @property string|null $WorkcenterCode Work center code
 */
class ManufacturingRecentTimeTransaction extends Entity
{
    public const string PATH = 'read/manufacturing/RecentTimeTransactions';

    public const array METHODS = ['GET'];

    public const ?string SCOPE = 'manufacturing-production';

    public const array TYPES = [
        'ID' => 'guid',
        'CustomerCode' => 'string',
        'CustomerCount' => 'int',
        'CustomerName' => 'string',
        'DataType' => 'int',
        'Date' => 'datetime',
        'Employee' => 'guid',
        'EndTime' => 'datetime',
        'HourStatus' => 'int',
        'IsFractionAllowedItem' => 'int',
        'IsOperationFinished' => 'int',
        'Item' => 'guid',
        'ItemCode' => 'string',
        'ItemPictureUrl' => 'string',
        'ItemUnit' => 'string',
        'LaborHours' => 'float',
        'MachineHours' => 'float',
        'Modified' => 'datetime',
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
        'StartTime' => 'datetime',
        'Status' => 'int',
        'Type' => 'int',
        'Warehouse' => 'guid',
        'Workcenter' => 'guid',
        'WorkcenterCode' => 'string',
    ];
}
