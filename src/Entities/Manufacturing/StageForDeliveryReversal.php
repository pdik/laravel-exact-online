<?php

declare(strict_types=1);

namespace Pdik\ExactOnline\Entities\Manufacturing;

use Carbon\CarbonImmutable;
use Pdik\ExactOnline\Entities\Entity;

/**
 * /api/v1/{division}/manufacturing/StageForDeliveryReversals (GET, POST)
 *
 * @see https://start.exactonline.nl/docs/HlpRestAPIResourcesDetails.aspx?name=ManufacturingStageForDeliveryReversals
 *
 * @property string|null $Id ID of this StageForDeliveryReversal
 * @property string|null $CreatedBy ID of creating user
 * @property string|null $CreatedByFullName Name of the creating user
 * @property CarbonImmutable|null $CreatedDate Date of this reversal
 * @property int|null $IsBatch Does the shop order receipt's item use batch numbers
 * @property int|null $IsFractionAllowedItem Indicates if fractions (for example 0.35) are allowed for quantities of the StageForDeliveryReversal's item
 * @property int|null $IsSerial Does the shop order receipt's item use serial numbers
 * @property string|null $Item Item reversed
 * @property string|null $ItemCode Code of item reversed
 * @property string|null $ItemDescription Description of item reversed
 * @property string|null $ItemPictureUrl Picture url of by-product item
 * @property float|null $Quantity Quantity reversed
 * @property string|null $RelatedId ID of the original stage for delivery entry, which is being reversed
 * @property string|null $ShopOrder Shop order being reversed to
 * @property int|null $ShopOrderNumber Number of shop order being reversed to
 * @property CarbonImmutable|null $TransactionDate Effective date of this StageForDeliveryReversal
 * @property string|null $Unit Unit of measurement abbreviation of item reversed
 * @property string|null $UnitDescription Unit of measurement of item reversed
 * @property string|null $Warehouse ID of the shop order warehouse
 * @property string|null $WarehouseCode Code of the shop order warehouse
 * @property string|null $WarehouseDescription Description of the shop order warehouse
 */
class StageForDeliveryReversal extends Entity
{
    public const string PATH = 'manufacturing/StageForDeliveryReversals';

    public const array METHODS = ['GET', 'POST'];

    public const array KEY = ['Id'];

    public const ?string SCOPE = 'manufacturing-production';

    public const array TYPES = [
        'Id' => 'guid',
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
        'Quantity' => 'float',
        'RelatedId' => 'guid',
        'ShopOrder' => 'guid',
        'ShopOrderNumber' => 'int',
        'TransactionDate' => 'datetime',
        'Unit' => 'string',
        'UnitDescription' => 'string',
        'Warehouse' => 'guid',
        'WarehouseCode' => 'string',
        'WarehouseDescription' => 'string',
    ];

    public const array REQUIRED = [
        'Quantity',
        'RelatedId',
        'ShopOrder',
        'TransactionDate',
    ];

    public const array READ_ONLY = [
        'Id',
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
        'ShopOrderNumber',
        'Unit',
        'UnitDescription',
        'Warehouse',
        'WarehouseCode',
        'WarehouseDescription',
    ];
}
