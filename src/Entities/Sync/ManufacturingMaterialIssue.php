<?php

declare(strict_types=1);

namespace Pdik\ExactOnline\Entities\Sync;

use Carbon\CarbonImmutable;
use Pdik\ExactOnline\Entities\Entity;

/**
 * /api/v1/{division}/sync/Manufacturing/MaterialIssues (GET)
 *
 * @see https://start.exactonline.nl/docs/HlpRestAPIResourcesDetails.aspx?name=SyncManufacturingMaterialIssues
 *
 * @property int|null $Timestamp Timestamp
 * @property string|null $CreatedBy ID of creating user
 * @property string|null $CreatedByFullName Name of the creating user
 * @property CarbonImmutable|null $CreatedDate Date this material issue was created
 * @property string|null $DraftStockTransactionID Serial or batch numbers are reserved prior to a POST to MaterialIssues. This DraftStockTransactionID represents the group of serial or batch...
 * @property bool|null $HasReversibleQuantity Indicates if this MaterialIssue has a quantity eligible to be reversed via MaterialReversals
 * @property int|null $IsBackflush Boolean indicating if this material issue was the result of shop order backflushing
 * @property int|null $IsBatch Does the material issue's item use batch numbers
 * @property int|null $IsFractionAllowedItem Indicates if fractions (for example 0.35) are allowed for quantities of the material issue's item
 * @property int|null $IsIssueFromChild Boolean indicating if this material issue was an issue to a parent shop order
 * @property int|null $IsSerial Does the material issue's item use serial numbers
 * @property string|null $Item Item issued
 * @property string|null $ItemCode Code of item issued
 * @property string|null $ItemDescription Description of item issued
 * @property string|null $ItemPictureUrl Picture url of item issued
 * @property string|null $Note Notes logged with this material issue
 * @property float|null $Quantity Quantity of this material issue
 * @property string|null $RelatedStockTransaction If this transaction was part of a SubOrderReceipt, this ID is the related ShopOrderReceipt.StockTransactionID.
 * @property string|null $ShopOrder ID of shop order issued to
 * @property string|null $ShopOrderMaterialPlan ID of shop order material plan
 * @property int|null $ShopOrderNumber Number of shop order issued to
 * @property string|null $StockTransactionId ID of stock transaction related to this material issue
 * @property string|null $StorageLocation ID of storage location issued from
 * @property string|null $StorageLocationCode Code of storage location issued from
 * @property string|null $StorageLocationDescription Description of storage location issued from
 * @property CarbonImmutable|null $TransactionDate Effective date of this material issue
 * @property string|null $Unit Unit of measurement abbreviation of item issued
 * @property string|null $UnitDescription Unit of measurement of item issued
 * @property string|null $Warehouse ID of warehouse issued from
 * @property string|null $WarehouseCode Code of warehouse issued from
 * @property string|null $WarehouseDescription Description of warehouse issued from
 */
class ManufacturingMaterialIssue extends Entity
{
    public const string PATH = 'sync/Manufacturing/MaterialIssues';

    public const array METHODS = ['GET'];

    public const array KEY = ['Timestamp'];

    public const ?string SCOPE = 'manufacturing-production';

    public const array TYPES = [
        'Timestamp' => 'int64',
        'CreatedBy' => 'guid',
        'CreatedByFullName' => 'string',
        'CreatedDate' => 'datetime',
        'DraftStockTransactionID' => 'guid',
        'HasReversibleQuantity' => 'bool',
        'IsBackflush' => 'int',
        'IsBatch' => 'int',
        'IsFractionAllowedItem' => 'int',
        'IsIssueFromChild' => 'int',
        'IsSerial' => 'int',
        'Item' => 'guid',
        'ItemCode' => 'string',
        'ItemDescription' => 'string',
        'ItemPictureUrl' => 'string',
        'Note' => 'string',
        'Quantity' => 'float',
        'RelatedStockTransaction' => 'guid',
        'ShopOrder' => 'guid',
        'ShopOrderMaterialPlan' => 'guid',
        'ShopOrderNumber' => 'int',
        'StockTransactionId' => 'guid',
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
}
