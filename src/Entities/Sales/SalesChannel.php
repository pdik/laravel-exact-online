<?php

declare(strict_types=1);

namespace Pdik\ExactOnline\Entities\Sales;

use Carbon\CarbonImmutable;
use Pdik\ExactOnline\Entities\Entity;

/**
 * /api/v1/{division}/sales/SalesChannels (GET, POST, PUT, DELETE)
 *
 * @see https://start.exactonline.nl/docs/HlpRestAPIResourcesDetails.aspx?name=SalesSalesChannels
 *
 * @property string|null $ID Primary key
 * @property bool|null $Active Active
 * @property string|null $Code Code of the sales channel
 * @property CarbonImmutable|null $Created Creation date
 * @property string|null $Creator User ID of creator
 * @property string|null $CreatorFullName Name of creator
 * @property string|null $Description Description of sales channel
 * @property int|null $Division Division code
 * @property CarbonImmutable|null $Modified Last modified date
 * @property string|null $Modifier User ID of modifier
 * @property string|null $ModifierFullName Name of modifier
 * @property string|null $Notes Notes
 */
class SalesChannel extends Entity
{
    public const string PATH = 'sales/SalesChannels';

    public const array METHODS = ['GET', 'POST', 'PUT', 'DELETE'];

    public const ?string SCOPE = 'crm-quotes sales-orders sales-invoices';

    public const array TYPES = [
        'ID' => 'guid',
        'Active' => 'bool',
        'Code' => 'string',
        'Created' => 'datetime',
        'Creator' => 'guid',
        'CreatorFullName' => 'string',
        'Description' => 'string',
        'Division' => 'int',
        'Modified' => 'datetime',
        'Modifier' => 'guid',
        'ModifierFullName' => 'string',
        'Notes' => 'string',
    ];

    public const array READ_ONLY = [
        'Created',
        'Creator',
        'CreatorFullName',
        'Division',
        'Modified',
        'Modifier',
        'ModifierFullName',
    ];

    public const array CREATE_ONLY = [
        'ID',
    ];
}
