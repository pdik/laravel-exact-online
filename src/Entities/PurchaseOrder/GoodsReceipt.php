<?php

declare(strict_types=1);

namespace Pdik\ExactOnline\Entities\PurchaseOrder;

use Carbon\CarbonImmutable;
use Pdik\ExactOnline\Entities\Entity;

/**
 * /api/v1/{division}/purchaseorder/GoodsReceipts (GET, POST, PUT)
 *
 * @see https://start.exactonline.nl/docs/HlpRestAPIResourcesDetails.aspx?name=PurchaseOrderGoodsReceipts
 *
 * @property string|null $ID Primary key
 * @property CarbonImmutable|null $Created Creation date
 * @property string|null $Creator User ID of the creator
 * @property string|null $CreatorFullName Name of the creator
 * @property string|null $Description Description of the goods receipt
 * @property int|null $Division Division code
 * @property string|null $Document Document that is linked to the goods receipt
 * @property string|null $DocumentSubject Document subject
 * @property int|null $EntryNumber Entry number of the resulting stock entry
 * @property int|null $GoodsReceiptLineCount Total row count of lines
 * @property list<GoodsReceiptLine>|null $GoodsReceiptLines Collection of receipt lines
 * @property CarbonImmutable|null $Modified Last modified date
 * @property string|null $Modifier User ID of the last modifier
 * @property string|null $ModifierFullName Name of the last modifier
 * @property CarbonImmutable|null $ReceiptDate Date of the goods receipt
 * @property int|null $ReceiptNumber Receipt number
 * @property string|null $Remarks Receipt note
 * @property string|null $Supplier Account ID of the supplier
 * @property string|null $SupplierCode Supplier code
 * @property string|null $SupplierContact ID of the contact person at the supplier
 * @property string|null $SupplierContactFullName Name of the contact person at the supplier
 * @property string|null $SupplierName Supplier name
 * @property string|null $Warehouse Warehouse ID
 * @property string|null $WarehouseCode Warehouse code
 * @property string|null $WarehouseDescription Description of the warehouse
 * @property string|null $YourRef The purchase invoice number provided by the supplier
 */
class GoodsReceipt extends Entity
{
    public const string PATH = 'purchaseorder/GoodsReceipts';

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
        'DocumentSubject' => 'string',
        'EntryNumber' => 'int',
        'GoodsReceiptLineCount' => 'int',
        'Modified' => 'datetime',
        'Modifier' => 'guid',
        'ModifierFullName' => 'string',
        'ReceiptDate' => 'datetime',
        'ReceiptNumber' => 'int',
        'Remarks' => 'string',
        'Supplier' => 'guid',
        'SupplierCode' => 'string',
        'SupplierContact' => 'guid',
        'SupplierContactFullName' => 'string',
        'SupplierName' => 'string',
        'Warehouse' => 'guid',
        'WarehouseCode' => 'string',
        'WarehouseDescription' => 'string',
        'YourRef' => 'string',
    ];

    public const array RELATIONS = [
        'GoodsReceiptLines' => GoodsReceiptLine::class,
    ];

    public const array REQUIRED = [
        'GoodsReceiptLines',
        'ReceiptDate',
    ];

    public const array READ_ONLY = [
        'ID',
        'Created',
        'Creator',
        'CreatorFullName',
        'Division',
        'DocumentSubject',
        'EntryNumber',
        'GoodsReceiptLineCount',
        'Modified',
        'Modifier',
        'ModifierFullName',
        'ReceiptNumber',
        'Supplier',
        'SupplierCode',
        'SupplierContact',
        'SupplierContactFullName',
        'SupplierName',
        'Warehouse',
        'WarehouseCode',
        'WarehouseDescription',
    ];

    public const array CREATE_ONLY = [
        'GoodsReceiptLines',
    ];
}
