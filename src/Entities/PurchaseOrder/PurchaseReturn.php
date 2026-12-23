<?php

declare(strict_types=1);

namespace Pdik\ExactOnline\Entities\PurchaseOrder;

use Carbon\CarbonImmutable;
use Pdik\ExactOnline\Entities\Entity;

/**
 * /api/v1/{division}/purchaseorder/PurchaseReturns (GET, POST, PUT)
 *
 * @see https://start.exactonline.nl/docs/HlpRestAPIResourcesDetails.aspx?name=PurchaseOrderPurchaseReturns
 *
 * @property string|null $ID Primary key
 * @property CarbonImmutable|null $Created Creation Date
 * @property string|null $Creator User ID of the creator
 * @property string|null $CreatorFullName Name of the creator
 * @property string|null $Description Description of the return
 * @property int|null $Division Division code
 * @property string|null $Document Document linked to the return
 * @property CarbonImmutable|null $Modified Last modified date
 * @property string|null $Modifier User ID of the last modifier
 * @property string|null $ModifierFullName Name of the last modifier
 * @property list<PurchaseReturnLine>|null $PurchaseReturnLines The collection of lines that belong to the purchase return.
 * @property string|null $Remarks Remarks linked to the return
 * @property CarbonImmutable|null $ReturnDate Date of the return
 * @property int|null $ReturnNumber Return number
 * @property int|null $Status Status
 * @property string|null $Supplier Reference to supplier account
 * @property string|null $SupplierAddress Reference for supplier address
 * @property string|null $SupplierContact Reference for contact of supplier
 * @property string|null $SupplierContactFullName Name of supplier
 * @property string|null $TrackingNumber Tracking number of the return
 * @property string|null $Warehouse Warehouse for the return
 * @property string|null $WarehouseCode Code of warehouse
 * @property string|null $WarehouseDescription Description of warehouse
 * @property string|null $YourRef Reference number linked to the return
 */
class PurchaseReturn extends Entity
{
    public const string PATH = 'purchaseorder/PurchaseReturns';

    public const array METHODS = ['GET', 'POST', 'PUT'];

    public const ?string SCOPE = 'logistics-wms';

    public const array TYPES = [
        'ID' => 'guid',
        'Created' => 'datetime',
        'Creator' => 'guid',
        'CreatorFullName' => 'string',
        'Description' => 'string',
        'Division' => 'int',
        'Document' => 'guid',
        'Modified' => 'datetime',
        'Modifier' => 'guid',
        'ModifierFullName' => 'string',
        'Remarks' => 'string',
        'ReturnDate' => 'datetime',
        'ReturnNumber' => 'int',
        'Status' => 'int',
        'Supplier' => 'guid',
        'SupplierAddress' => 'guid',
        'SupplierContact' => 'guid',
        'SupplierContactFullName' => 'string',
        'TrackingNumber' => 'string',
        'Warehouse' => 'guid',
        'WarehouseCode' => 'string',
        'WarehouseDescription' => 'string',
        'YourRef' => 'string',
    ];

    public const array RELATIONS = [
        'PurchaseReturnLines' => PurchaseReturnLine::class,
    ];

    public const array REQUIRED = [
        'PurchaseReturnLines',
        'ReturnDate',
    ];

    public const array READ_ONLY = [
        'Created',
        'Creator',
        'CreatorFullName',
        'Division',
        'Modified',
        'Modifier',
        'ModifierFullName',
        'ReturnNumber',
        'Status',
        'Supplier',
        'SupplierAddress',
        'SupplierContact',
        'SupplierContactFullName',
        'Warehouse',
        'WarehouseCode',
        'WarehouseDescription',
    ];

    public const array CREATE_ONLY = [
        'ID',
        'PurchaseReturnLines',
    ];
}
