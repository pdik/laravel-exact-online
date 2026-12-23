<?php

declare(strict_types=1);

namespace Pdik\ExactOnline\Entities\Logistics;

use Carbon\CarbonImmutable;
use Pdik\ExactOnline\Entities\Entity;

/**
 * /api/v1/{division}/logistics/ItemChargeRelation (GET)
 *
 * @see https://start.exactonline.nl/docs/HlpRestAPIResourcesDetails.aspx?name=LogisticsItemChargeRelation
 *
 * @property string|null $ID Primary key of relationship between item and item charge
 * @property float|null $Amount Item charge amount per unit
 * @property string|null $ChargeCode Code of item charge
 * @property string|null $ChargeDescription Description of item charge
 * @property string|null $ChargeID Item charge ID
 * @property string|null $ChargeVATCode VAT code that is used when the item charge is registered
 * @property string|null $ChargeVATDescription Description of VAT Code
 * @property float|null $ChargeVATPercentage VAT percentage of the VAT code
 * @property string|null $ChargeVATType Indicates how the VAT amount should be calculated in relation to the item charge amount. B = VAT 0% (Only base amount), E = Excluding, I = I...
 * @property CarbonImmutable|null $Created Creation date
 * @property string|null $Creator User ID of creator
 * @property string|null $CreatorFullName Name of creator
 * @property string|null $Currency Currency of the item charge
 * @property int|null $Division Division code
 * @property string|null $ItemCode Code of item
 * @property string|null $ItemDescription Description of item
 * @property string|null $ItemID Item ID
 * @property CarbonImmutable|null $Modified Last modified date
 * @property string|null $Modifier User ID of modifier
 * @property string|null $ModifierFullName Name of modifier
 * @property float|null $Quantity Quantity of the item charge requires in the item
 * @property float|null $TotalAmount Total of item charge amount per unit x quantity
 */
class ItemChargeRelation extends Entity
{
    public const string PATH = 'logistics/ItemChargeRelation';

    public const array METHODS = ['GET'];

    public const ?string SCOPE = 'logistics-items';

    public const array TYPES = [
        'ID' => 'guid',
        'Amount' => 'float',
        'ChargeCode' => 'string',
        'ChargeDescription' => 'string',
        'ChargeID' => 'guid',
        'ChargeVATCode' => 'string',
        'ChargeVATDescription' => 'string',
        'ChargeVATPercentage' => 'float',
        'ChargeVATType' => 'string',
        'Created' => 'datetime',
        'Creator' => 'guid',
        'CreatorFullName' => 'string',
        'Currency' => 'string',
        'Division' => 'int',
        'ItemCode' => 'string',
        'ItemDescription' => 'string',
        'ItemID' => 'guid',
        'Modified' => 'datetime',
        'Modifier' => 'guid',
        'ModifierFullName' => 'string',
        'Quantity' => 'float',
        'TotalAmount' => 'float',
    ];
}
