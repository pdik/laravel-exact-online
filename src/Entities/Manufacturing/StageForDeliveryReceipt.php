<?php

declare(strict_types=1);

namespace Pdik\ExactOnline\Entities\Manufacturing;

use Carbon\CarbonImmutable;
use Pdik\ExactOnline\Entities\Entity;

/**
 * /api/v1/{division}/manufacturing/StageForDeliveryReceipts (GET, POST)
 *
 * @see https://start.exactonline.nl/docs/HlpRestAPIResourcesDetails.aspx?name=ManufacturingStageForDeliveryReceipts
 *
 * @property string|null $Id ID of staged for delivery entry
 * @property string|null $CreatedBy ID of creating user
 * @property string|null $CreatedByFullName Name of the creating user
 * @property CarbonImmutable|null $CreatedDate Date this Stage for delivery wa created
 * @property bool|null $HasReversibleQuantity Indicates if this StageForDeliveryReceipt has a quantity eligible to be reversed via StageForDeliveryReversals
 * @property int|null $IsBatch Does the shop order receipt's item use batch numbers
 * @property int|null $IsFractionAllowedItem Indicates if fractions (for example 0.35) are allowed for quantities of the stage for delivery receipt's item
 * @property int|null $IsSerial Does the shop order receipt's item use serial numbers
 * @property string|null $Item Item staged for delivery
 * @property string|null $ItemCode Code of item staged for delivery
 * @property string|null $ItemDescription Description of item staged for delivery
 * @property string|null $ItemPictureUrl Picture url of shop order item
 * @property float|null $Quantity Quantity of this StageForDeliveryReceipt
 * @property string|null $RelatedId ID of the original stage for delivery entry
 * @property string|null $ShopOrder Shop order staged for delivery
 * @property int|null $ShopOrderNumber Number of shop order staged for delivery
 * @property CarbonImmutable|null $TransactionDate Effective date of this stage for delivery receipt
 * @property string|null $Unit Unit of measurement abbreviation of item finished
 * @property string|null $UnitDescription Unit of measurement of item finished
 * @property string|null $Warehouse ID of the shop order warehouse
 * @property string|null $WarehouseCode Code of the shop order warehouse
 * @property string|null $WarehouseDescription Description of the shop order warehouse
 */
class StageForDeliveryReceipt extends Entity
{
    public const string PATH = 'manufacturing/StageForDeliveryReceipts';

    public const array METHODS = ['GET', 'POST'];

    public const array KEY = ['Id'];

    public const ?string SCOPE = 'manufacturing-production';

    public const array TYPES = [
        'Id' => 'guid',
        'CreatedBy' => 'guid',
        'CreatedByFullName' => 'string',
        'CreatedDate' => 'datetime',
        'HasReversibleQuantity' => 'bool',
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
        'ShopOrder',
        'TransactionDate',
    ];

    public const array READ_ONLY = [
        'Id',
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
        'RelatedId',
        'ShopOrderNumber',
        'Unit',
        'UnitDescription',
        'Warehouse',
        'WarehouseCode',
        'WarehouseDescription',
    ];
}
