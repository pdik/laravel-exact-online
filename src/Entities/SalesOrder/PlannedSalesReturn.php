<?php

declare(strict_types=1);

namespace Pdik\ExactOnline\Entities\SalesOrder;

use Carbon\CarbonImmutable;
use Pdik\ExactOnline\Entities\Entity;

/**
 * /api/v1/{division}/salesorder/PlannedSalesReturns (GET, POST, PUT, DELETE)
 *
 * @see https://start.exactonline.nl/docs/HlpRestAPIResourcesDetails.aspx?name=SalesOrderPlannedSalesReturns
 *
 * @property string|null $PlannedSalesReturnID Primary key
 * @property CarbonImmutable|null $Created Creation date
 * @property string|null $Creator User ID of the creator
 * @property string|null $CreatorFullName Name of the creator
 * @property string|null $DeliveredTo Reference to the customer where item is delivered to/customer returning items
 * @property string|null $DeliveredToContactPerson Reference to the contact person of customer where item is delivered to/customer returning items
 * @property string|null $DeliveredToContactPersonFullName Name of contact person of delivered to customer
 * @property string|null $DeliveredToName Name of delivered to customer
 * @property string|null $DeliveryAddress Delivered to address
 * @property string|null $Description Description of the planned sales return
 * @property int|null $Division Division code
 * @property string|null $Document Document that is manually linked to the planned sales return
 * @property string|null $DocumentSubject Subject of Document
 * @property CarbonImmutable|null $Modified Last modified date
 * @property string|null $Modifier User ID of modifier
 * @property string|null $ModifierFullName Name of modifier
 * @property list<PlannedSalesReturnLine>|null $PlannedSalesReturnLines Collection of planned sales return lines
 * @property string|null $Remarks Remarks
 * @property CarbonImmutable|null $ReturnDate Date of planned sales return
 * @property int|null $ReturnNumber Human readable id of the planned sales return
 * @property int|null $Source Source of planned sales return entry: 1-Manual entry, 2-Web service
 * @property int|null $Status Planned sales return status: 20-Open, 30-Confirmed, 50-Processed
 * @property string|null $Warehouse ID of warehouse to receive the returning items
 * @property string|null $WarehouseCode Code of warehouse to receive the returning items
 * @property string|null $WarehouseDescription Description of warehouse to receive the returning items
 */
class PlannedSalesReturn extends Entity
{
    public const string PATH = 'salesorder/PlannedSalesReturns';

    public const array METHODS = ['GET', 'POST', 'PUT', 'DELETE'];

    public const array KEY = ['PlannedSalesReturnID'];

    public const ?string SCOPE = 'sales-orders';

    public const array TYPES = [
        'PlannedSalesReturnID' => 'guid',
        'Created' => 'datetime',
        'Creator' => 'guid',
        'CreatorFullName' => 'string',
        'DeliveredTo' => 'guid',
        'DeliveredToContactPerson' => 'guid',
        'DeliveredToContactPersonFullName' => 'string',
        'DeliveredToName' => 'string',
        'DeliveryAddress' => 'guid',
        'Description' => 'string',
        'Division' => 'int',
        'Document' => 'guid',
        'DocumentSubject' => 'string',
        'Modified' => 'datetime',
        'Modifier' => 'guid',
        'ModifierFullName' => 'string',
        'Remarks' => 'string',
        'ReturnDate' => 'datetime',
        'ReturnNumber' => 'int',
        'Source' => 'int',
        'Status' => 'int',
        'Warehouse' => 'guid',
        'WarehouseCode' => 'string',
        'WarehouseDescription' => 'string',
    ];

    public const array RELATIONS = [
        'PlannedSalesReturnLines' => PlannedSalesReturnLine::class,
    ];

    public const array REQUIRED = [
        'DeliveredTo',
        'PlannedSalesReturnLines',
        'Warehouse',
    ];

    public const array READ_ONLY = [
        'Created',
        'Creator',
        'CreatorFullName',
        'DeliveredToContactPersonFullName',
        'DeliveredToName',
        'DeliveryAddress',
        'Division',
        'Document',
        'DocumentSubject',
        'Modified',
        'Modifier',
        'ModifierFullName',
        'ReturnNumber',
        'Source',
        'WarehouseCode',
        'WarehouseDescription',
    ];

    public const array CREATE_ONLY = [
        'PlannedSalesReturnID',
        'PlannedSalesReturnLines',
    ];
}
