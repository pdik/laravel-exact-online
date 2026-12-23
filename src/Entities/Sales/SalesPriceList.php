<?php

declare(strict_types=1);

namespace Pdik\ExactOnline\Entities\Sales;

use Carbon\CarbonImmutable;
use Pdik\ExactOnline\Entities\Entity;

/**
 * /api/v1/{division}/sales/SalesPriceLists (GET)
 *
 * @see https://start.exactonline.nl/docs/HlpRestAPIResourcesDetails.aspx?name=SalesSalesPriceLists
 *
 * @property string|null $ID Primary key. Price list ID
 * @property string|null $Code Price list code
 * @property CarbonImmutable|null $Created Creation date
 * @property string|null $Creator User ID of creator
 * @property string|null $CreatorFullName Name of creator
 * @property string|null $Currency All prices in the price list are stored in this currency
 * @property string|null $Description Price list description
 * @property int|null $Division Division code
 * @property int|null $Entity Indicates the entity (1 - Item, 2 - Item group) on which this price list is based
 * @property CarbonImmutable|null $Modified Last modified date
 * @property string|null $Modifier User ID of modifier
 * @property string|null $ModifierFullName Name of modifier
 * @property string|null $Notes Explanation or extra information can be stored in the notes
 * @property int|null $Type Indicates the type (1 - Customer, 2 - Standard) on which this price list applies
 */
class SalesPriceList extends Entity
{
    public const string PATH = 'sales/SalesPriceLists';

    public const array METHODS = ['GET'];

    public const ?string SCOPE = 'sales-prices';

    public const array TYPES = [
        'ID' => 'guid',
        'Code' => 'string',
        'Created' => 'datetime',
        'Creator' => 'guid',
        'CreatorFullName' => 'string',
        'Currency' => 'string',
        'Description' => 'string',
        'Division' => 'int',
        'Entity' => 'int',
        'Modified' => 'datetime',
        'Modifier' => 'guid',
        'ModifierFullName' => 'string',
        'Notes' => 'string',
        'Type' => 'int',
    ];
}
