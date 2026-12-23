<?php

declare(strict_types=1);

namespace Pdik\ExactOnline\Entities\Logistics;

use Carbon\CarbonImmutable;
use Pdik\ExactOnline\Entities\Entity;

/**
 * /api/v1/{division}/logistics/CustomerItems (GET, POST, PUT, DELETE)
 *
 * @see https://start.exactonline.nl/docs/HlpRestAPIResourcesDetails.aspx?name=LogisticsCustomerItems
 *
 * @property string|null $ID Primary key
 * @property string|null $Account ID of the customer
 * @property string|null $AccountCode Code of the customer account
 * @property string|null $AccountName Name of the customer account
 * @property CarbonImmutable|null $Created Creation date
 * @property string|null $Creator User ID of creator
 * @property string|null $CreatorFullName Name of creator
 * @property string|null $CustomerItemCode Customer’s item code
 * @property int|null $Division Division code
 * @property string|null $Item Item ID
 * @property string|null $ItemCode Item code
 * @property string|null $ItemDescription Description of Item
 * @property CarbonImmutable|null $Modified Last modified date
 * @property string|null $Modifier User ID of modifier
 * @property string|null $ModifierFullName Name of modifier
 */
class CustomerItem extends Entity
{
    public const string PATH = 'logistics/CustomerItems';

    public const array METHODS = ['GET', 'POST', 'PUT', 'DELETE'];

    public const ?string SCOPE = 'logistics-items';

    public const array TYPES = [
        'ID' => 'guid',
        'Account' => 'guid',
        'AccountCode' => 'string',
        'AccountName' => 'string',
        'Created' => 'datetime',
        'Creator' => 'guid',
        'CreatorFullName' => 'string',
        'CustomerItemCode' => 'string',
        'Division' => 'int',
        'Item' => 'guid',
        'ItemCode' => 'string',
        'ItemDescription' => 'string',
        'Modified' => 'datetime',
        'Modifier' => 'guid',
        'ModifierFullName' => 'string',
    ];

    public const array REQUIRED = [
        'ID',
        'Account',
        'Item',
    ];

    public const array READ_ONLY = [
        'AccountCode',
        'AccountName',
        'Created',
        'Creator',
        'CreatorFullName',
        'Division',
        'ItemCode',
        'ItemDescription',
        'Modified',
        'Modifier',
        'ModifierFullName',
    ];

    public const array CREATE_ONLY = [
        'ID',
    ];
}
