<?php

declare(strict_types=1);

namespace Pdik\ExactOnline\Entities\Sales;

use Carbon\CarbonImmutable;
use Pdik\ExactOnline\Entities\Entity;

/**
 * /api/v1/{division}/sales/ShippingMethods (GET)
 *
 * @see https://start.exactonline.nl/docs/HlpRestAPIResourcesDetails.aspx?name=SalesShippingMethods
 *
 * @property string|null $ID Primary key
 * @property bool|null $Active Active
 * @property float|null $Amount Amount of Shipping Cost
 * @property string|null $Code Code of the shipping method
 * @property CarbonImmutable|null $Created Creation date
 * @property string|null $Creator User ID of creator
 * @property string|null $CreatorFullName Name of creator
 * @property string|null $Description Description of shipping method
 * @property int|null $Division Division code
 * @property CarbonImmutable|null $Modified Last modified date
 * @property string|null $Modifier User ID of modifier
 * @property string|null $ModifierFullName Name of modifier
 * @property string|null $Notes Notes
 * @property string|null $ShippingRatesURL Shipping method rates URL
 * @property string|null $TrackingURL Tracking URL
 * @property string|null $VATCode VAT Code
 * @property string|null $VATCodeDescription Description of VAT Code
 * @property float|null $VATPercentage The VAT Percentage of the VAT code
 */
class ShippingMethod extends Entity
{
    public const string PATH = 'sales/ShippingMethods';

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
        'Modified' => 'datetime',
        'Modifier' => 'guid',
        'ModifierFullName' => 'string',
        'Notes' => 'string',
        'ShippingRatesURL' => 'string',
        'TrackingURL' => 'string',
        'VATCode' => 'string',
        'VATCodeDescription' => 'string',
        'VATPercentage' => 'float',
    ];
}
