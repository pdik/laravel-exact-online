<?php

declare(strict_types=1);

namespace Pdik\ExactOnline\Entities\Manufacturing;

use Carbon\CarbonImmutable;
use Pdik\ExactOnline\Entities\Entity;

/**
 * /api/v1/{division}/manufacturing/ShopOrderReceipts (GET, POST)
 *
 * @see https://start.exactonline.nl/docs/HlpRestAPIResourcesDetails.aspx?name=ManufacturingShopOrderReceipts
 *
 * @property string|null $StockTransactionId ID of stock transaction of this ShopOrderReceipt
 * @property string|null $CreatedBy ID of creating user
 * @property string|null $CreatedByFullName Name of the creating user
 * @property CarbonImmutable|null $CreatedDate Date of this ShopOrderReceipt
 * @property string|null $DraftStockTransactionID Serial or batch numbers are reserved prior to a POST to ShopOrderReceipts. This DraftStockTransactionID represents the group of serial or ba...
 * @property bool|null $HasReversibleQuantity Indicates if this ShopOrderReceipt has a quantity eligible to be reversed via ShopOrderReversals
 * @property int|null $IsBatch Does the shop order receipt's item use batch numbers
 * @property int|null $IsFractionAllowedItem Indicates if fractions (for example 0.35) are allowed for quantities of the shop order receipt's item
 * @property bool|null $IsIssueToParent Boolean indicating if this ShopOrderReceipt was part of an SubOrderReceipt
 * @property int|null $IsSerial Does the shop order receipt's item use serial numbers
 * @property string|null $Item Item finished
 * @property string|null $ItemCode Code of item finished
 * @property string|null $ItemDescription Description of item finished
 * @property string|null $ItemPictureUrl Picture url of shop order item
 * @property string|null $ParentShopOrder Parent shop order if this ShopOrderReceipt is part of a SubOrderReceipt
 * @property int|null $ParentShopOrderNumber Parent shop order number if this ShopOrderReceipt is part of a SubOrderReceipt
 * @property float|null $Quantity Quantity of this ShopOrderReceipt
 * @property int|null $ReceiptNumber Number to identify the shop order stock receipts of a finished item
 * @property string|null $RelatedStockTransaction If this transaction was part of a SubOrderReceipt, this ID is the related MaterialIssue.StockTransactionID.
 * @property string|null $ShopOrder Shop order finished
 * @property int|null $ShopOrderNumber Number of shop order finished
 * @property string|null $StorageLocation ID of storage location finished to
 * @property string|null $StorageLocationCode Code of storage location finished to
 * @property string|null $StorageLocationDescription Description of storage location finished to
 * @property CarbonImmutable|null $TransactionDate Effective date of this ShopOrderReceipt
 * @property string|null $Unit Unit of measurement abbreviation of item finished
 * @property string|null $UnitDescription Unit of measurement of item finished
 * @property string|null $Warehouse ID of warehouse finished to
 * @property string|null $WarehouseCode Code of warehouse finished to
 * @property string|null $WarehouseDescription Description of warehouse finished to
 */
class ShopOrderReceipt extends Entity
{
    public const string PATH = 'manufacturing/ShopOrderReceipts';

    public const array METHODS = ['GET', 'POST'];

    public const array KEY = ['StockTransactionId'];

    public const ?string SCOPE = 'manufacturing-shopfloor';

    public const array TYPES = [
        'StockTransactionId' => 'guid',
        'CreatedBy' => 'guid',
        'CreatedByFullName' => 'string',
        'CreatedDate' => 'datetime',
        'DraftStockTransactionID' => 'guid',
        'HasReversibleQuantity' => 'bool',
        'IsBatch' => 'int',
        'IsFractionAllowedItem' => 'int',
        'IsIssueToParent' => 'bool',
        'IsSerial' => 'int',
        'Item' => 'guid',
        'ItemCode' => 'string',
        'ItemDescription' => 'string',
        'ItemPictureUrl' => 'string',
        'ParentShopOrder' => 'guid',
        'ParentShopOrderNumber' => 'int',
        'Quantity' => 'float',
        'ReceiptNumber' => 'int',
        'RelatedStockTransaction' => 'guid',
        'ShopOrder' => 'guid',
        'ShopOrderNumber' => 'int',
        'StorageLocation' => 'guid',
        'StorageLocationCode' => 'string',
        'StorageLocationDescription' => 'string',
        'TransactionDate' => 'datetime',
        'Unit' => 'string',
        'UnitDescription' => 'string',
        'Warehouse' => 'guid',
        'WarehouseCode' => 'string',
        'WarehouseDescription' => 'string',
    ];

    public const array REQUIRED = [
        'Quantity',
        'ShopOrder',
        'TransactionDate',
    ];

    public const array READ_ONLY = [
        'StockTransactionId',
        'CreatedBy',
        'CreatedByFullName',
        'CreatedDate',
        'HasReversibleQuantity',
        'IsBatch',
        'IsFractionAllowedItem',
        'IsIssueToParent',
        'IsSerial',
        'Item',
        'ItemCode',
        'ItemDescription',
        'ItemPictureUrl',
        'ParentShopOrder',
        'ParentShopOrderNumber',
        'ReceiptNumber',
        'RelatedStockTransaction',
        'ShopOrderNumber',
        'StorageLocationCode',
        'StorageLocationDescription',
        'Unit',
        'UnitDescription',
        'Warehouse',
        'WarehouseCode',
        'WarehouseDescription',
    ];
}
