<?php

declare(strict_types=1);

namespace Pdik\ExactOnline\Entities\Read;

use Pdik\ExactOnline\Entities\Entity;

/**
 * /api/v1/{division}/read/logistics/ItemDetailsByID (GET)
 *
 * @see https://start.exactonline.nl/docs/HlpRestAPIResourcesDetails.aspx?name=ReadLogisticsItemDetailsByID
 *
 * @property string|null $ID A guid that is the unique identifier of the item
 * @property string|null $Code Item code
 * @property string|null $Description Description of the item
 * @property bool|null $IsFractionAllowedItem Indicates if fractions (for example 0.35) are allowed for quantities of this item
 * @property bool|null $IsSalesItem Indicates if the item can be sold
 * @property string|null $SalesCurrency Currency of the sales price
 * @property float|null $SalesPrice Sales price of the item
 */
class LogisticsItemDetailsByID extends Entity
{
    public const string PATH = 'read/logistics/ItemDetailsByID';

    public const array METHODS = ['GET'];

    public const ?string SCOPE = 'logistics-items';

    public const array TYPES = [
        'ID' => 'guid',
        'Code' => 'string',
        'Description' => 'string',
        'IsFractionAllowedItem' => 'bool',
        'IsSalesItem' => 'bool',
        'SalesCurrency' => 'string',
        'SalesPrice' => 'float',
    ];
}
