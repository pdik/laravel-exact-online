<?php

declare(strict_types=1);

namespace Pdik\ExactOnline\Entities\Manufacturing;

use Carbon\CarbonImmutable;
use Pdik\ExactOnline\Entities\Entity;

/**
 * /api/v1/{division}/manufacturing/SubOrderReversals (GET, POST)
 *
 * @see https://start.exactonline.nl/docs/HlpRestAPIResourcesDetails.aspx?name=ManufacturingSubOrderReversals
 *
 * @property string|null $MaterialReversalStockTransactionId MaterialReversal.StockTransactionId related to this SubOrderReversal's MaterialReversal
 * @property string|null $CreatedBy ID of creating user
 * @property string|null $CreatedByFullName Name of the creating user
 * @property CarbonImmutable|null $CreatedDate Creation date of this SubOrderReversal
 * @property int|null $IsBatch Does the SubOrderReversal's item use batch numbers
 * @property int|null $IsFractionAllowedItem Indicates if fractions (for example 0.35) are allowed for quantities of the SubOrderReversal's item
 * @property int|null $IsSerial Does the SubOrderReversal's item use serial numbers
 * @property string|null $Item Item reversed
 * @property string|null $ItemCode Code of item reversed
 * @property string|null $ItemDescription Description of item reversed
 * @property string|null $ItemPictureUrl Picture url of shop order item
 * @property string|null $Note Notes logged with this reversal
 * @property string|null $OriginalMaterialIssueStockTransactionId MaterialIssue.StockTransactionId related to this SubOrderReceipt's original MaterialIssue
 * @property string|null $OriginalShopOrderReceiptStockTransactionId ShopOrderReceipt.StockTransactionId related to this SubOrderReceipt's original ShopOrderReceipt
 * @property string|null $ParentShopOrder Shop order reversed from
 * @property int|null $ParentShopOrderNumber Number of shop order reversed from
 * @property float|null $Quantity Quantity of this SubOrderReversal
 * @property string|null $ShopOrderReversalStockTransactionId ShopOrderReversal.StockTransactionId related to this SubOrderReversal's ShopOrderReversal
 * @property string|null $SubShopOrder Shop order reversed to
 * @property int|null $SubShopOrderNumber Number of shop order reversed to
 * @property CarbonImmutable|null $TransactionDate Effective date of this SubOrderReversal
 * @property string|null $Unit Unit of measurement abbreviation of this SubOrderReversal's item
 * @property string|null $UnitDescription Unit of measurement of this SubOrderReversal's item
 * @property string|null $Warehouse ID of warehouse of this SubOrderReversal
 * @property string|null $WarehouseCode Code of warehouse of this SubOrderReversal
 * @property string|null $WarehouseDescription Description of warehouse of this SubOrderReversal
 */
class SubOrderReversal extends Entity
{
    public const string PATH = 'manufacturing/SubOrderReversals';

    public const array METHODS = ['GET', 'POST'];

    public const array KEY = ['MaterialReversalStockTransactionId'];

    public const ?string SCOPE = 'manufacturing-production';

    public const array TYPES = [
        'MaterialReversalStockTransactionId' => 'guid',
        'CreatedBy' => 'guid',
        'CreatedByFullName' => 'string',
        'CreatedDate' => 'datetime',
        'IsBatch' => 'int',
        'IsFractionAllowedItem' => 'int',
        'IsSerial' => 'int',
        'Item' => 'guid',
        'ItemCode' => 'string',
        'ItemDescription' => 'string',
        'ItemPictureUrl' => 'string',
        'Note' => 'string',
        'OriginalMaterialIssueStockTransactionId' => 'guid',
        'OriginalShopOrderReceiptStockTransactionId' => 'guid',
        'ParentShopOrder' => 'guid',
        'ParentShopOrderNumber' => 'int',
        'Quantity' => 'float',
        'ShopOrderReversalStockTransactionId' => 'guid',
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
        'OriginalMaterialIssueStockTransactionId',
        'TransactionDate',
    ];

    public const array READ_ONLY = [
        'MaterialReversalStockTransactionId',
        'CreatedBy',
        'CreatedByFullName',
        'CreatedDate',
        'IsBatch',
        'IsFractionAllowedItem',
        'IsSerial',
        'Item',
        'ItemCode',
        'ItemDescription',
        'ItemPictureUrl',
        'OriginalShopOrderReceiptStockTransactionId',
        'ParentShopOrder',
        'ParentShopOrderNumber',
        'Quantity',
        'ShopOrderReversalStockTransactionId',
        'SubShopOrder',
        'SubShopOrderNumber',
        'Unit',
        'UnitDescription',
        'Warehouse',
        'WarehouseCode',
        'WarehouseDescription',
    ];
}
