<?php

declare(strict_types=1);

namespace Pdik\ExactOnline\Entities\Manufacturing;

use Carbon\CarbonImmutable;
use Pdik\ExactOnline\Entities\Entity;

/**
 * /api/v1/{division}/manufacturing/SubOrderReceipts (GET, POST)
 *
 * @see https://start.exactonline.nl/docs/HlpRestAPIResourcesDetails.aspx?name=ManufacturingSubOrderReceipts
 *
 * @property string|null $ShopOrderReceiptStockTransactionId ShopOrderReceipt.StockTransactionId related to this SubOrderReceipt
 * @property string|null $CreatedBy ID of creating user
 * @property string|null $CreatedByFullName Name of the creating user
 * @property CarbonImmutable|null $CreatedDate Creation date of this SubOrderReceipt
 * @property string|null $DraftStockTransactionID Serial or batch numbers are reserved prior to a POST to SubOrderReceipt. This DraftStockTransactionID represents the group of serial or batc...
 * @property bool|null $HasReversibleQuantity Indicates if this SubOrderReceipt has a quantity eligible to be reversed via SubOrderReversals
 * @property int|null $IsBatch Does the SubOrderReceipt's item use batch numbers
 * @property int|null $IsFractionAllowedItem Indicates if fractions (for example 0.35) are allowed for quantities of the SubOrderReceipt's item
 * @property int|null $IsSerial Does the SubOrderReceipt's item use serial numbers
 * @property string|null $Item Item of this SubOrderReceipt
 * @property string|null $ItemCode Code of this SubOrderReceipt's item
 * @property string|null $ItemDescription Description of this SubOrderReceipt's item
 * @property string|null $ItemPictureUrl Picture url of shop order item
 * @property string|null $MaterialIssueStockTransactionId MaterialIssue.StockTransactionId related to this SubOrderReceipt
 * @property string|null $ParentShopOrder Shop order issued to
 * @property string|null $ParentShopOrderMaterialPlan Shop order material plan issued to
 * @property int|null $ParentShopOrderNumber Number of shop order issued to
 * @property float|null $Quantity Quantity of this SubOrderReceipt
 * @property string|null $SubShopOrder Shop order issued from
 * @property int|null $SubShopOrderNumber Number of shop order issued from
 * @property CarbonImmutable|null $TransactionDate Effective date of this SubOrderReceipt
 * @property string|null $Unit Unit of measurement abbreviation of this SubOrderReceipt's item
 * @property string|null $UnitDescription Unit of measurement of this SubOrderReceipt's item
 * @property string|null $Warehouse ID of warehouse SubOrderReceipt
 * @property string|null $WarehouseCode Code of warehouse SubOrderReceipt
 * @property string|null $WarehouseDescription Description of warehouse SubOrderReceipt
 */
class SubOrderReceipt extends Entity
{
    public const string PATH = 'manufacturing/SubOrderReceipts';

    public const array METHODS = ['GET', 'POST'];

    public const array KEY = ['ShopOrderReceiptStockTransactionId'];

    public const ?string SCOPE = 'manufacturing-production';

    public const array TYPES = [
        'ShopOrderReceiptStockTransactionId' => 'guid',
        'CreatedBy' => 'guid',
        'CreatedByFullName' => 'string',
        'CreatedDate' => 'datetime',
        'DraftStockTransactionID' => 'guid',
        'HasReversibleQuantity' => 'bool',
        'IsBatch' => 'int',
        'IsFractionAllowedItem' => 'int',
        'IsSerial' => 'int',
        'Item' => 'guid',
        'ItemCode' => 'string',
        'ItemDescription' => 'string',
        'ItemPictureUrl' => 'string',
        'MaterialIssueStockTransactionId' => 'guid',
        'ParentShopOrder' => 'guid',
        'ParentShopOrderMaterialPlan' => 'guid',
        'ParentShopOrderNumber' => 'int',
        'Quantity' => 'float',
        'SubShopOrder' => 'guid',
        'SubShopOrderNumber' => 'int',
        'TransactionDate' => 'datetime',
        'Unit' => 'string',
        'UnitDescription' => 'string',
        'Warehouse' => 'guid',
        'WarehouseCode' => 'string',
        'WarehouseDescription' => 'string',
    ];

    public const array REQUIRED = [
        'Quantity',
        'SubShopOrder',
        'TransactionDate',
    ];

    public const array READ_ONLY = [
        'ShopOrderReceiptStockTransactionId',
        'CreatedBy',
        'CreatedByFullName',
        'CreatedDate',
        'HasReversibleQuantity',
        'IsBatch',
        'IsFractionAllowedItem',
        'IsSerial',
        'Item',
        'ItemCode',
        'ItemDescription',
        'ItemPictureUrl',
        'MaterialIssueStockTransactionId',
        'ParentShopOrder',
        'ParentShopOrderMaterialPlan',
        'ParentShopOrderNumber',
        'SubShopOrderNumber',
        'Unit',
        'UnitDescription',
        'Warehouse',
        'WarehouseCode',
        'WarehouseDescription',
    ];
}
