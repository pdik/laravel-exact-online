<?php

declare(strict_types=1);

namespace Pdik\ExactOnline\Entities\Inventory;

use Carbon\CarbonImmutable;
use Pdik\ExactOnline\Entities\Entity;

/**
 * /api/v1/{division}/inventory/ProcessWarehouseTransfer (POST)
 *
 * @see https://start.exactonline.nl/docs/HlpRestAPIResourcesDetails.aspx?name=InventoryProcessWarehouseTransfer
 *
 * @property string|null $TransferID A guid that is the unique identifier of the warehouse transfer
 * @property int|null $Division Division code
 * @property CarbonImmutable|null $TransferDate Transfer Date
 */
class ProcessWarehouseTransfer extends Entity
{
    public const string PATH = 'inventory/ProcessWarehouseTransfer';

    public const array METHODS = ['POST'];

    public const array KEY = ['TransferID'];

    public const ?string SCOPE = 'logistics-inventory';

    public const array TYPES = [
        'TransferID' => 'guid',
        'Division' => 'int',
        'TransferDate' => 'datetime',
    ];

    public const array REQUIRED = [
        'TransferID',
    ];

    public const array READ_ONLY = [
        'Division',
    ];
}
