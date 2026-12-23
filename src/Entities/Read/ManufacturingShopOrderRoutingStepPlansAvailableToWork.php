<?php

declare(strict_types=1);

namespace Pdik\ExactOnline\Entities\Read;

use Carbon\CarbonImmutable;
use Pdik\ExactOnline\Entities\Entity;

/**
 * /api/v1/{division}/read/manufacturing/ShopOrderRoutingStepPlansAvailableToWork (GET)
 *
 * @see https://start.exactonline.nl/docs/HlpRestAPIResourcesDetails.aspx?name=ReadManufacturingShopOrderRoutingStepPlansAvailableToWork
 *
 * @property string|null $RoutingStep Routing Step ID
 * @property string|null $CustomerCode Customer code
 * @property int|null $CustomerCount Count of customers
 * @property string|null $CustomerName Customer name
 * @property int|null $DataType Type of data returned by query - for internal use
 * @property int|null $DateAscendingOrder Planned dates ascending order
 * @property int|null $DateDescendingOrder Planned dates descending order
 * @property string|null $ExtraDescription Extra description
 * @property bool|null $IsFractionAllowedItem Is fraction allowed item
 * @property bool|null $IsReleased Is released
 * @property bool|null $IsRunOperationFinished Is run operation finished
 * @property bool|null $IsSetupOperationFinished Is setup operation finished
 * @property string|null $Item Item
 * @property string|null $ItemCode Item code
 * @property int|null $ItemCodeAscendingOrder Shop order item code ascending order
 * @property int|null $ItemCodeDescendingOrder Shop order item code descending order
 * @property string|null $ItemDescription Item description
 * @property string|null $ItemVersion Item version ID
 * @property string|null $ItemVersionNotes Item version notes
 * @property int|null $LineNumber Sequence
 * @property string|null $Notes Shop order notes
 * @property string|null $Operation Operation
 * @property string|null $OperationCode Operation code
 * @property string|null $PictureThumbnailPath PictureThumbnailPath
 * @property CarbonImmutable|null $PlannedDate Planned date
 * @property float|null $PlannedQuantity Planned quantity
 * @property float|null $PlannedSetupHours Planned setup hours
 * @property int|null $Priority Priority of the shop order
 * @property string|null $Project Shop order project
 * @property string|null $ProjectCode Shop order project code
 * @property string|null $ProjectDescription Project description
 * @property float|null $QuantityCompleted QuantityCompleted
 * @property string|null $RoutingStepDescription Routing step description
 * @property string|null $RoutingStepRealizationNotes RoutingStepRealizationNotes
 * @property int|null $RoutingStepStatus Routing step status
 * @property string|null $RoutingStepStatusDescription Routing step status description
 * @property int|null $RoutingStepType Routing step type
 * @property CarbonImmutable|null $RunStartTime Run start time
 * @property int|null $RunStatus Run timed status
 * @property string|null $RunTimedTimeTransaction Run timed time transaction
 * @property int|null $SalesOrderCount Count of Sales order
 * @property int|null $SalesOrderLineNumber Sales order line number
 * @property int|null $SalesOrderNumber Sales order number
 * @property float|null $SetupPercentComplete SetupPercentComplete
 * @property CarbonImmutable|null $SetupStartTime Setup start time
 * @property int|null $SetupStatus Setup timed status
 * @property string|null $SetupTimedTimeTransaction Setup timed time transaction
 * @property string|null $ShopOrder Shop order ID
 * @property string|null $ShopOrderDescription Shop order description
 * @property int|null $ShopOrderNumber Shop order number
 * @property int|null $ShopOrderNumberAscendingOrder Shop order number ascending order
 * @property int|null $ShopOrderNumberDescendingOrder Shop order number descending order
 * @property int|null $ShopOrderStatus Shop order status
 * @property string|null $Unit Description of unit
 * @property string|null $Warehouse ID of warehouse where shop order is finished
 * @property string|null $Workcenter Workcenter
 * @property string|null $WorkcenterCode Workcenter code
 */
class ManufacturingShopOrderRoutingStepPlansAvailableToWork extends Entity
{
    public const string PATH = 'read/manufacturing/ShopOrderRoutingStepPlansAvailableToWork';

    public const array METHODS = ['GET'];

    public const array KEY = ['RoutingStep'];

    public const ?string SCOPE = 'manufacturing-production';

    public const array TYPES = [
        'RoutingStep' => 'guid',
        'CustomerCode' => 'string',
        'CustomerCount' => 'int',
        'CustomerName' => 'string',
        'DataType' => 'int',
        'DateAscendingOrder' => 'int',
        'DateDescendingOrder' => 'int',
        'ExtraDescription' => 'string',
        'IsFractionAllowedItem' => 'bool',
        'IsReleased' => 'bool',
        'IsRunOperationFinished' => 'bool',
        'IsSetupOperationFinished' => 'bool',
        'Item' => 'guid',
        'ItemCode' => 'string',
        'ItemCodeAscendingOrder' => 'int',
        'ItemCodeDescendingOrder' => 'int',
        'ItemDescription' => 'string',
        'ItemVersion' => 'guid',
        'ItemVersionNotes' => 'string',
        'LineNumber' => 'int',
        'Notes' => 'string',
        'Operation' => 'guid',
        'OperationCode' => 'string',
        'PictureThumbnailPath' => 'string',
        'PlannedDate' => 'datetime',
        'PlannedQuantity' => 'float',
        'PlannedSetupHours' => 'float',
        'Priority' => 'int',
        'Project' => 'guid',
        'ProjectCode' => 'string',
        'ProjectDescription' => 'string',
        'QuantityCompleted' => 'float',
        'RoutingStepDescription' => 'string',
        'RoutingStepRealizationNotes' => 'string',
        'RoutingStepStatus' => 'int',
        'RoutingStepStatusDescription' => 'string',
        'RoutingStepType' => 'int',
        'RunStartTime' => 'datetime',
        'RunStatus' => 'int',
        'RunTimedTimeTransaction' => 'guid',
        'SalesOrderCount' => 'int',
        'SalesOrderLineNumber' => 'int',
        'SalesOrderNumber' => 'int',
        'SetupPercentComplete' => 'float',
        'SetupStartTime' => 'datetime',
        'SetupStatus' => 'int',
        'SetupTimedTimeTransaction' => 'guid',
        'ShopOrder' => 'guid',
        'ShopOrderDescription' => 'string',
        'ShopOrderNumber' => 'int',
        'ShopOrderNumberAscendingOrder' => 'int',
        'ShopOrderNumberDescendingOrder' => 'int',
        'ShopOrderStatus' => 'int',
        'Unit' => 'string',
        'Warehouse' => 'guid',
        'Workcenter' => 'guid',
        'WorkcenterCode' => 'string',
    ];
}
