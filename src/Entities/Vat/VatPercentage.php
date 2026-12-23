<?php

declare(strict_types=1);

namespace Pdik\ExactOnline\Entities\Vat;

use Carbon\CarbonImmutable;
use Pdik\ExactOnline\Entities\Entity;

/**
 * /api/v1/{division}/vat/VatPercentages (GET)
 *
 * @see https://start.exactonline.nl/docs/HlpRestAPIResourcesDetails.aspx?name=VATVatPercentages
 *
 * @property string|null $ID Primary key
 * @property CarbonImmutable|null $Created Creation date
 * @property string|null $Creator User ID of creator
 * @property string|null $CreatorFullName Name of creator
 * @property int|null $Division Division code
 * @property CarbonImmutable|null $EndDate End date of the date range during which this percentage is valid
 * @property int|null $LineNumber Line number
 * @property CarbonImmutable|null $Modified Last modified date
 * @property string|null $Modifier User ID of modifier
 * @property string|null $ModifierFullName Name of modifier
 * @property float|null $Percentage Percentage
 * @property CarbonImmutable|null $StartDate Start date of the date range during which this percentage is valid
 * @property int|null $Type 0 = Normal, 1 = Extra duty
 * @property string|null $VATCodeID VAT code
 */
class VatPercentage extends Entity
{
    public const string PATH = 'vat/VatPercentages';

    public const array METHODS = ['GET'];

    public const ?string SCOPE = 'financial-accounting';

    public const array TYPES = [
        'ID' => 'guid',
        'Created' => 'datetime',
        'Creator' => 'guid',
        'CreatorFullName' => 'string',
        'Division' => 'int',
        'EndDate' => 'datetime',
        'LineNumber' => 'int',
        'Modified' => 'datetime',
        'Modifier' => 'guid',
        'ModifierFullName' => 'string',
        'Percentage' => 'float',
        'StartDate' => 'datetime',
        'Type' => 'int',
        'VATCodeID' => 'guid',
    ];
}
