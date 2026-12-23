<?php

declare(strict_types=1);

namespace Pdik\ExactOnline\Entities\Manufacturing;

use Carbon\CarbonImmutable;
use Pdik\ExactOnline\Entities\Entity;
use Pdik\ExactOnline\Entities\SalesOrder\SalesOrderLine;

/**
 * /api/v1/{division}/manufacturing/ShopOrders (GET, POST, PUT, DELETE)
 *
 * @see https://start.exactonline.nl/docs/HlpRestAPIResourcesDetails.aspx?name=ManufacturingShopOrders
 *
 * @property string|null $ID Primary key
 * @property string|null $CADDrawingURL URL to CAD Drawing Specified on General tab shoporder
 * @property string|null $Costcenter The cost center linked to the shop order
 * @property string|null $CostcenterDescription Description of Costcenter
 * @property string|null $Costunit The cost unit linked to the shop order
 * @property string|null $CostunitDescription Description of Costunit
 * @property CarbonImmutable|null $Created Creation date
 * @property string|null $Creator User ID of creator
 * @property string|null $CreatorFullName Name of creator
 * @property string|null $CustomField Custom field endpoint. Provided only for the Exact Online Premium users.
 * @property string|null $Description Description of the shop order
 * @property int|null $Division Division code
 * @property CarbonImmutable|null $EntryDate Date on which the shop order was entered, does not need to be the same as syscreated date but is usually the same.
 * @property int|null $IsBatch Indicates if the item created by this shoporder is a batch item or not
 * @property int|null $IsFractionAllowedItem Indicates if fractions (for example 0.35) are allowed for quantities of the item created by this shoporder
 * @property int|null $IsInPlanning Indicator that Shop order is in planning
 * @property int|null $IsOnHold Indicator if the Shop order is on hold
 * @property int|null $IsReleased Indicator that the Shop order has been released to production
 * @property int|null $IsSerial Does the material plan's item use serial numbers
 * @property string|null $Item Reference to the item created by this shoporder
 * @property string|null $ItemBarcode Barcode of the item created by this shop order
 * @property string|null $ItemCode Code of the item created by this shop order
 * @property string|null $ItemDescription Description of the item created by this shop order
 * @property string|null $ItemPictureUrl URL of the picture linked to the item created by this shop order
 * @property string|null $ItemVersion Reference to ItemVersion
 * @property string|null $ItemVersionDescription Description of Item Version
 * @property CarbonImmutable|null $Modified Last modified date
 * @property string|null $Modifier User ID of modifier
 * @property string|null $ModifierFullName Name of modifier
 * @property string|null $Notes Notes - only viewed internally
 * @property CarbonImmutable|null $PlannedDate Planned end date of this shop order
 * @property float|null $PlannedQuantity Planned quantity
 * @property CarbonImmutable|null $PlannedStartDate Planned start date of this shop order
 * @property float|null $ProducedQuantity Quantity finished
 * @property int|null $ProductionLeadDays Production lead days
 * @property string|null $Project Reference to Project
 * @property string|null $ProjectDescription Description of Project
 * @property float|null $ReadyToShipQuantity Quantity ready to ship
 * @property int|null $SalesOrderLineCount Number of sales orders linked to this shop order
 * @property list<SalesOrderLine>|null $SalesOrderLines Collection of Sales order lines
 * @property string|null $SelectionCode ID of selection code. Only supported by the Plus, Professional and Premium editions for Wholesale & Distribution and Manufacturing
 * @property string|null $SelectionCodeCode Code of Selection code
 * @property string|null $SelectionCodeDescription Description of Selection code
 * @property int|null $ShopOrderByProductPlanBackflushCount Number of shop order by-product plans, which are backflushed, for this shop order
 * @property int|null $ShopOrderByProductPlanCount Number of shop order by-product plans for this shop order
 * @property string|null $ShopOrderMain Shop order main
 * @property int|null $ShopOrderMainNumber Shop order main number
 * @property int|null $ShopOrderMaterialPlanBackflushCount Number of shop order material plans, which are backflushed, for this shop order
 * @property int|null $ShopOrderMaterialPlanCount Number of shop order material plans for this shop order
 * @property list<ShopOrderMaterialPlan>|null $ShopOrderMaterialPlans Collection of Shop order Material plans
 * @property int|null $ShopOrderMaterialPlansNonIssuedByproductsCount Count of non-issued shop order material plans related to byproducts
 * @property int|null $ShopOrderMaterialPlansNonIssuedMaterialsCount Count of non-issued shop order material plans related to materials
 * @property int|null $ShopOrderNumber Unique number to indentify the shop order
 * @property string|null $ShopOrderNumberString Unique number to indentify the shop order (as a string to allow OData filtering, e.g. $filter=substringof('123',ShopOrderNumberString) eq tr...
 * @property string|null $ShopOrderParent Shop order parent
 * @property int|null $ShopOrderParentNumber Shop order parent number
 * @property int|null $ShopOrderRoutingStepPlanCount Number of shop order routing step plans for this shop order
 * @property list<ShopOrderRoutingStepPlan>|null $ShopOrderRoutingStepPlans Collection of Shop order Routing step plans
 * @property int|null $Status Indicates the status of the Shop Order: 10 Open, 20 In process, 30 Finished, 40 Completed
 * @property int|null $SubShopOrderCount The count of material lines of this shop order, which have been linked to a sub order
 * @property int|null $Type Type of shoporder: always 9040 Regular
 * @property string|null $Unit Unit of the item created by this shop order
 * @property string|null $UnitDescription Unit description of the unit of the item created by this shop order
 * @property string|null $Warehouse Reference to the Warehouse associated with the Shop order
 * @property string|null $WarehouseCode Code of Warehouse
 * @property string|null $WarehouseDescription Description of Warehouse
 * @property string|null $YourRef Your reference (of the customer)
 */
class ShopOrder extends Entity
{
    public const string PATH = 'manufacturing/ShopOrders';

    public const array METHODS = ['GET', 'POST', 'PUT', 'DELETE'];

    public const ?string SCOPE = 'manufacturing-shopfloor';

    public const array TYPES = [
        'ID' => 'guid',
        'CADDrawingURL' => 'string',
        'Costcenter' => 'string',
        'CostcenterDescription' => 'string',
        'Costunit' => 'string',
        'CostunitDescription' => 'string',
        'Created' => 'datetime',
        'Creator' => 'guid',
        'CreatorFullName' => 'string',
        'CustomField' => 'string',
        'Description' => 'string',
        'Division' => 'int',
        'EntryDate' => 'datetime',
        'IsBatch' => 'int',
        'IsFractionAllowedItem' => 'int',
        'IsInPlanning' => 'int',
        'IsOnHold' => 'int',
        'IsReleased' => 'int',
        'IsSerial' => 'int',
        'Item' => 'guid',
        'ItemBarcode' => 'string',
        'ItemCode' => 'string',
        'ItemDescription' => 'string',
        'ItemPictureUrl' => 'string',
        'ItemVersion' => 'guid',
        'ItemVersionDescription' => 'string',
        'Modified' => 'datetime',
        'Modifier' => 'guid',
        'ModifierFullName' => 'string',
        'Notes' => 'string',
        'PlannedDate' => 'datetime',
        'PlannedQuantity' => 'float',
        'PlannedStartDate' => 'datetime',
        'ProducedQuantity' => 'float',
        'ProductionLeadDays' => 'int',
        'Project' => 'guid',
        'ProjectDescription' => 'string',
        'ReadyToShipQuantity' => 'float',
        'SalesOrderLineCount' => 'int',
        'SelectionCode' => 'guid',
        'SelectionCodeCode' => 'string',
        'SelectionCodeDescription' => 'string',
        'ShopOrderByProductPlanBackflushCount' => 'int',
        'ShopOrderByProductPlanCount' => 'int',
        'ShopOrderMain' => 'guid',
        'ShopOrderMainNumber' => 'int',
        'ShopOrderMaterialPlanBackflushCount' => 'int',
        'ShopOrderMaterialPlanCount' => 'int',
        'ShopOrderMaterialPlansNonIssuedByproductsCount' => 'int',
        'ShopOrderMaterialPlansNonIssuedMaterialsCount' => 'int',
        'ShopOrderNumber' => 'int',
        'ShopOrderNumberString' => 'string',
        'ShopOrderParent' => 'guid',
        'ShopOrderParentNumber' => 'int',
        'ShopOrderRoutingStepPlanCount' => 'int',
        'Status' => 'int',
        'SubShopOrderCount' => 'int',
        'Type' => 'int',
        'Unit' => 'string',
        'UnitDescription' => 'string',
        'Warehouse' => 'guid',
        'WarehouseCode' => 'string',
        'WarehouseDescription' => 'string',
        'YourRef' => 'string',
    ];

    public const array RELATIONS = [
        'SalesOrderLines' => SalesOrderLine::class,
        'ShopOrderMaterialPlans' => ShopOrderMaterialPlan::class,
        'ShopOrderRoutingStepPlans' => ShopOrderRoutingStepPlan::class,
    ];

    public const array REQUIRED = [
        'Item',
        'PlannedQuantity',
    ];

    public const array READ_ONLY = [
        'CostcenterDescription',
        'CostunitDescription',
        'Created',
        'Creator',
        'CreatorFullName',
        'CustomField',
        'Division',
        'IsBatch',
        'IsFractionAllowedItem',
        'IsSerial',
        'ItemBarcode',
        'ItemCode',
        'ItemDescription',
        'ItemPictureUrl',
        'ItemVersionDescription',
        'Modified',
        'Modifier',
        'ModifierFullName',
        'ProducedQuantity',
        'ProjectDescription',
        'SalesOrderLineCount',
        'SalesOrderLines',
        'SelectionCodeCode',
        'SelectionCodeDescription',
        'ShopOrderByProductPlanBackflushCount',
        'ShopOrderByProductPlanCount',
        'ShopOrderMain',
        'ShopOrderMainNumber',
        'ShopOrderMaterialPlanBackflushCount',
        'ShopOrderMaterialPlanCount',
        'ShopOrderMaterialPlans',
        'ShopOrderMaterialPlansNonIssuedByproductsCount',
        'ShopOrderMaterialPlansNonIssuedMaterialsCount',
        'ShopOrderNumber',
        'ShopOrderNumberString',
        'ShopOrderParent',
        'ShopOrderParentNumber',
        'ShopOrderRoutingStepPlanCount',
        'ShopOrderRoutingStepPlans',
        'Status',
        'SubShopOrderCount',
        'Type',
        'Unit',
        'UnitDescription',
        'WarehouseCode',
        'WarehouseDescription',
    ];

    public const array CREATE_ONLY = [
        'ID',
    ];
}
