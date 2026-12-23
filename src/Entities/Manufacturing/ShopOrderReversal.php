<?php

declare(strict_types=1);

namespace Pdik\ExactOnline\Entities\Manufacturing;

use Carbon\CarbonImmutable;
use Pdik\ExactOnline\Entities\Entity;

/**
 * /api/v1/{division}/manufacturing/ShopOrderReversals (GET, POST)
 *
 * @see https://start.exactonline.nl/docs/HlpRestAPIResourcesDetails.aspx?name=ManufacturingShopOrderReversals
 *
 * @property string|null $ReversalStockTransactionId ID of stock transaction related to this ShopOrderReversal
 * @property string|null $CreatedBy ID of creating user
 * @property string|null $CreatedByFullName Name of the creating user
 * @property CarbonImmutable|null $CreatedDate Date of this reversal
 * @property int|null $IsBatch Does the ShopOrderReversal's item use batch numbers
 * @property int|null $IsFractionAllowedItem Indicates if fractions (for example 0.35) are allowed for quantities of the ShopOrderReversal's item
 * @property int|null $IsSerial Does the ShopOrderReversal's item use serial numbers
 * @property string|null $Item Item reversed
 * @property string|null $ItemCode Code of item reversed
 * @property string|null $ItemDescription Description of item reversed
 * @property string|null $ItemPictureUrl Picture url of shop order item
 * @property string|null $Note Notes associated with this reversal
 * @property string|null $OriginalStockTransactionId ID of the original stock transaction, which was reversed
 * @property float|null $Quantity Quantity reversed
 * @property string|null $ShopOrder Shop order being reversed
 * @property int|null $ShopOrderNumber Number of shop order being reversed
 * @property string|null $StorageLocation ID of storage location reversed from
 * @property string|null $StorageLocationCode Code of storage location reversed from
 * @property string|null $StorageLocationDescription Description of storage location reversed from
 * @property CarbonImmutable|null $TransactionDate Effective date of this ShopOrderReversal
 * @property string|null $Unit Unit of measurement abbreviation of item reversed
 * @property string|null $UnitDescription Unit of measurement of item reversed
 * @property string|null $Warehouse ID of warehouse reversed from
 * @property string|null $WarehouseCode Code of warehouse reversed from
 * @property string|null $WarehouseDescription Description of warehouse reversed from
 */
class ShopOrderReversal extends Entity
{
    public const string PATH = 'manufacturing/ShopOrderReversals';

    public const array METHODS = ['GET', 'POST'];

    public const array KEY = ['ReversalStockTransactionId'];

    public const ?string SCOPE = 'manufacturing-shopfloor';

    public const array TYPES = [
        'ReversalStockTransactionId' => 'guid',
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
        'OriginalStockTransactionId' => 'guid',
        'Quantity' => 'float',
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
        'OriginalStockTransactionId',
        'TransactionDate',
    ];

    public const array READ_ONLY = [
        'ReversalStockTransactionId',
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
        'Quantity',
        'ShopOrder',
        'ShopOrderNumber',
        'StorageLocation',
        'StorageLocationCode',
        'StorageLocationDescription',
        'Unit',
        'UnitDescription',
        'Warehouse',
        'WarehouseCode',
        'WarehouseDescription',
    ];
}
