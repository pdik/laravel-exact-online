<?php

declare(strict_types=1);

namespace Pdik\ExactOnline\Entities\Inventory;

use Carbon\CarbonImmutable;
use Pdik\ExactOnline\Entities\Entity;

/**
 * /api/v1/{division}/inventory/BatchNumbers (GET)
 *
 * @see https://start.exactonline.nl/docs/HlpRestAPIResourcesDetails.aspx?name=InventoryBatchNumbers
 *
 * @property string|null $ID A guid that is the unique identifier of the batch number
 * @property float|null $AvailableQuantity Available quantity of this batch number. If available quantity is empty, the batch number is available quantity is 0
 * @property string|null $BatchNumber Human readable batch number
 * @property CarbonImmutable|null $Created Creation date
 * @property string|null $Creator User ID of creator
 * @property string|null $CreatorFullName Name of creator
 * @property string|null $CustomField Custom field endpoint. Provided only for the Exact Online Premium users.
 * @property int|null $Division Division code
 * @property CarbonImmutable|null $ExpiryDate Expiry date of effective period for batch number
 * @property int|null $IsBlocked Boolean value indicating whether or not the batch number is blocked
 * @property string|null $Item Item
 * @property string|null $ItemCode Item code
 * @property string|null $ItemDescription Description of item
 * @property CarbonImmutable|null $Modified Last modified date
 * @property string|null $Modifier User ID of modifier
 * @property string|null $ModifierFullName Name of modifier
 * @property string|null $Remarks Remarks
 * @property mixed $StorageLocations Total quantity available per location
 * @property mixed $Warehouses Total quantity available per warehouse
 */
class BatchNumber extends Entity
{
    public const string PATH = 'inventory/BatchNumbers';

    public const array METHODS = ['GET'];

    public const ?string SCOPE = 'logistics-items';

    public const array TYPES = [
        'ID' => 'guid',
        'AvailableQuantity' => 'float',
        'BatchNumber' => 'string',
        'Created' => 'datetime',
        'Creator' => 'guid',
        'CreatorFullName' => 'string',
        'CustomField' => 'string',
        'Division' => 'int',
        'ExpiryDate' => 'datetime',
        'IsBlocked' => 'int',
        'Item' => 'guid',
        'ItemCode' => 'string',
        'ItemDescription' => 'string',
        'Modified' => 'datetime',
        'Modifier' => 'guid',
        'ModifierFullName' => 'string',
        'Remarks' => 'string',
        'StorageLocations' => 'mixed',
        'Warehouses' => 'mixed',
    ];
}
