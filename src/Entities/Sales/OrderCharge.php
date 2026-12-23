<?php

declare(strict_types=1);

namespace Pdik\ExactOnline\Entities\Sales;

use Carbon\CarbonImmutable;
use Pdik\ExactOnline\Entities\Entity;

/**
 * /api/v1/{division}/sales/OrderCharges (GET)
 *
 * @see https://start.exactonline.nl/docs/HlpRestAPIResourcesDetails.aspx?name=SalesOrderCharges
 *
 * @property string|null $ID Primary key
 * @property bool|null $Active Active
 * @property float|null $Amount Amount of order charge
 * @property string|null $Code Code of the order charge
 * @property CarbonImmutable|null $Created Creation date
 * @property string|null $Creator User ID of creator
 * @property string|null $CreatorFullName Name of creator
 * @property string|null $Description Description of order charge
 * @property int|null $Division Division code
 * @property string|null $GLAccount ID of GLAccount
 * @property string|null $GLAccountCode Code of GLAccount
 * @property string|null $GLAccountDescription Description of GLAccount
 * @property CarbonImmutable|null $Modified Last modified date
 * @property string|null $Modifier User ID of modifier
 * @property string|null $ModifierFullName Name of modifier
 * @property string|null $VATCode VAT Code
 * @property string|null $VATDescription Description of VAT Code
 * @property float|null $VATPercentage The VAT Percentage of the VAT Code
 */
class OrderCharge extends Entity
{
    public const string PATH = 'sales/OrderCharges';

    public const array METHODS = ['GET'];

    public const ?string SCOPE = 'sales-orders';

    public const array TYPES = [
        'ID' => 'guid',
        'Active' => 'bool',
        'Amount' => 'float',
        'Code' => 'string',
        'Created' => 'datetime',
        'Creator' => 'guid',
        'CreatorFullName' => 'string',
        'Description' => 'string',
        'Division' => 'int',
        'GLAccount' => 'guid',
        'GLAccountCode' => 'string',
        'GLAccountDescription' => 'string',
        'Modified' => 'datetime',
        'Modifier' => 'guid',
        'ModifierFullName' => 'string',
        'VATCode' => 'string',
        'VATDescription' => 'string',
        'VATPercentage' => 'float',
    ];
}
