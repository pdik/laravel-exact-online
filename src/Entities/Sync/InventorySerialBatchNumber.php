<?php

declare(strict_types=1);

namespace Pdik\ExactOnline\Entities\Sync;

use Carbon\CarbonImmutable;
use Pdik\ExactOnline\Entities\Entity;

/**
 * /api/v1/{division}/sync/Inventory/SerialBatchNumbers (GET)
 *
 * @see https://start.exactonline.nl/docs/HlpRestAPIResourcesDetails.aspx?name=SyncInventorySerialBatchNumbers
 *
 * @property int|null $Timestamp Timestamp
 * @property CarbonImmutable|null $Created Creation date
 * @property string|null $Creator User ID of creator
 * @property string|null $CreatorFullName Name of creator
 * @property int|null $Division Division code
 * @property CarbonImmutable|null $EndDate End date of effective period for serial or batch number
 * @property string|null $ID A guid that is the unique identifier of the serial or batch number
 * @property int|null $IsBlocked Boolean value indicating whether or not the serial or batch number is blocked
 * @property string|null $Item Item
 * @property string|null $ItemCode Item code
 * @property string|null $ItemDescription Description of item
 * @property CarbonImmutable|null $Modified Last modified date
 * @property string|null $Modifier User ID of modifier
 * @property string|null $ModifierFullName Name of modifier
 * @property string|null $Remarks Remarks
 * @property string|null $SerialBatchNumber Human readable serial or batch number
 * @property CarbonImmutable|null $StartDate Start date of effective period for serial number
 * @property int|null $Type Type of number (serial or batch) Available values: 1 = Serial number 2 = Batch number
 */
class InventorySerialBatchNumber extends Entity
{
    public const string PATH = 'sync/Inventory/SerialBatchNumbers';

    public const array METHODS = ['GET'];

    public const array KEY = ['Timestamp'];

    public const ?string SCOPE = 'logistics-items';

    public const array TYPES = [
        'Timestamp' => 'int64',
        'Created' => 'datetime',
        'Creator' => 'guid',
        'CreatorFullName' => 'string',
        'Division' => 'int',
        'EndDate' => 'datetime',
        'ID' => 'guid',
        'IsBlocked' => 'int',
        'Item' => 'guid',
        'ItemCode' => 'string',
        'ItemDescription' => 'string',
        'Modified' => 'datetime',
        'Modifier' => 'guid',
        'ModifierFullName' => 'string',
        'Remarks' => 'string',
        'SerialBatchNumber' => 'string',
        'StartDate' => 'datetime',
        'Type' => 'int',
    ];
}
