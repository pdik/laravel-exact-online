<?php

declare(strict_types=1);

namespace Pdik\ExactOnline\Entities\Inventory;

use Carbon\CarbonImmutable;
use Pdik\ExactOnline\Entities\Entity;

/**
 * /api/v1/{division}/inventory/FinishAssemblyOrder (POST)
 *
 * @see https://start.exactonline.nl/docs/HlpRestAPIResourcesDetails.aspx?name=InventoryFinishAssemblyOrder
 *
 * @property string|null $AssemblyOrder A guid that is the unique identifier of the assembly order
 * @property string|null $AssembledItemStorageLocation Storage location of assembled item
 * @property CarbonImmutable|null $AssemblyDate Date of the assembly order is initiated
 * @property list<StockBatchNumber>|null $BatchNumbers The collection of batch numbers that belongs to the assembled and part items in the assembly order
 * @property string|null $Description Description of assembly order
 * @property int|null $Division Division code
 * @property float|null $FinishOrderQuantity Finish order quantity of assembly order
 * @property string|null $Notes Notes of assembly order
 * @property list<StockSerialNumber>|null $SerialNumbers The collection of serial numbers that belongs to the assembled and part items in the assembly order
 */
class FinishAssemblyOrder extends Entity
{
    public const string PATH = 'inventory/FinishAssemblyOrder';

    public const array METHODS = ['POST'];

    public const array KEY = ['AssemblyOrder'];

    public const ?string SCOPE = 'logistics-inventory';

    public const array TYPES = [
        'AssemblyOrder' => 'guid',
        'AssembledItemStorageLocation' => 'guid',
        'AssemblyDate' => 'datetime',
        'Description' => 'string',
        'Division' => 'int',
        'FinishOrderQuantity' => 'float',
        'Notes' => 'string',
    ];

    public const array RELATIONS = [
        'BatchNumbers' => StockBatchNumber::class,
        'SerialNumbers' => StockSerialNumber::class,
    ];

    public const array REQUIRED = [
        'AssemblyOrder',
        'FinishOrderQuantity',
    ];

    public const array READ_ONLY = [
        'Division',
    ];
}
