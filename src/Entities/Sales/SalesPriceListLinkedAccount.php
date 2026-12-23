<?php

declare(strict_types=1);

namespace Pdik\ExactOnline\Entities\Sales;

use Carbon\CarbonImmutable;
use Pdik\ExactOnline\Entities\Entity;

/**
 * /api/v1/{division}/sales/SalesPriceListLinkedAccounts (GET)
 *
 * @see https://start.exactonline.nl/docs/HlpRestAPIResourcesDetails.aspx?name=SalesSalesPriceListLinkedAccounts
 *
 * @property string|null $ID Primary key. Customer account ID
 * @property string|null $Code Customer account code, fixed length numeric string with leading spaces, length 18. IMPORTANT: When you use OData $filter on this field you h...
 * @property CarbonImmutable|null $Created Creation date
 * @property string|null $Creator User ID of creator
 * @property string|null $CreatorFullName Name of creator
 * @property int|null $Division Division code
 * @property CarbonImmutable|null $Modified Last modified date
 * @property string|null $Modifier User ID of modifier
 * @property string|null $ModifierFullName Name of modifier
 * @property string|null $Name Customer account name
 * @property string|null $PriceList Price list ID
 */
class SalesPriceListLinkedAccount extends Entity
{
    public const string PATH = 'sales/SalesPriceListLinkedAccounts';

    public const array METHODS = ['GET'];

    public const ?string SCOPE = 'sales-prices';

    public const array TYPES = [
        'ID' => 'guid',
        'Code' => 'string',
        'Created' => 'datetime',
        'Creator' => 'guid',
        'CreatorFullName' => 'string',
        'Division' => 'int',
        'Modified' => 'datetime',
        'Modifier' => 'guid',
        'ModifierFullName' => 'string',
        'Name' => 'string',
        'PriceList' => 'guid',
    ];

    public const array PADDED = ['Code' => 18];
}
