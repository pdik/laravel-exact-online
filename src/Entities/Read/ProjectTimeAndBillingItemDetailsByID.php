<?php

declare(strict_types=1);

namespace Pdik\ExactOnline\Entities\Read;

use Pdik\ExactOnline\Entities\Entity;

/**
 * /api/v1/{division}/read/project/TimeAndBillingItemDetailsByID (GET)
 *
 * @see https://start.exactonline.nl/docs/HlpRestAPIResourcesDetails.aspx?name=ReadProjectTimeAndBillingItemDetailsByID
 *
 * @property string|null $ID Primary key
 * @property string|null $Code The code of the item used in time and billing projects
 * @property string|null $Description The description of the item used in time and billing projects
 * @property bool|null $IsFractionAllowedItem A boolean field to indicated if this item's quantity is allowed to be used in fraction's, which changes the calculation of the total amount...
 * @property bool|null $IsSalesItem A boolean field to indicated if this item is enabled to be used in a invoice proposal
 * @property string|null $SalesCurrency The code of the sales currency used in this item
 * @property float|null $SalesPrice Sales price of the item which is used when processing sales invoice
 */
class ProjectTimeAndBillingItemDetailsByID extends Entity
{
    public const string PATH = 'read/project/TimeAndBillingItemDetailsByID';

    public const array METHODS = ['GET'];

    public const ?string SCOPE = 'projects-billing';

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
