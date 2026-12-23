<?php

declare(strict_types=1);

namespace Pdik\ExactOnline\Entities\Inventory;

use Pdik\ExactOnline\Entities\Entity;

/**
 * /api/v1/{division}/inventory/ProcessStockCount (POST)
 *
 * @see https://start.exactonline.nl/docs/HlpRestAPIResourcesDetails.aspx?name=InventoryProcessStockCount
 *
 * @property string|null $StockCountID A guid that is the unique identifier of the stock count.
 * @property int|null $Division Division code
 * @property string|null $ErrorMessage Contains the error message if an error occurred during the processing of the stock count.
 * @property string|null $SuccessMessage Contains information if the stock count was successfully processed.
 */
class ProcessStockCount extends Entity
{
    public const string PATH = 'inventory/ProcessStockCount';

    public const array METHODS = ['POST'];

    public const array KEY = ['StockCountID'];

    public const ?string SCOPE = 'logistics-inventory';

    public const array TYPES = [
        'StockCountID' => 'guid',
        'Division' => 'int',
        'ErrorMessage' => 'string',
        'SuccessMessage' => 'string',
    ];

    public const array REQUIRED = [
        'StockCountID',
    ];

    public const array READ_ONLY = [
        'Division',
        'ErrorMessage',
        'SuccessMessage',
    ];
}
