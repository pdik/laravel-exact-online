<?php

declare(strict_types=1);

namespace Pdik\ExactOnline\Entities\Assets;

use Carbon\CarbonImmutable;
use Pdik\ExactOnline\Entities\Entity;

/**
 * /api/v1/{division}/assets/CommercialBuildingValues (GET)
 *
 * @see https://start.exactonline.nl/docs/HlpRestAPIResourcesDetails.aspx?name=AssetsCommercialBuildingValues
 *
 * @property string|null $ID Primary key
 * @property string|null $Asset Asset
 * @property CarbonImmutable|null $Created Creation date
 * @property string|null $Creator User ID of creator
 * @property string|null $CreatorFullName Name of creator
 * @property int|null $Division Division code
 * @property CarbonImmutable|null $EndDate End date of the date range during which this percentage is valid
 * @property int|null $LineNumber Line number
 * @property float|null $MinimumValue Minimum Value
 * @property CarbonImmutable|null $Modified Last modified date
 * @property string|null $Modifier User ID of modifier
 * @property string|null $ModifierFullName Name of modifier
 * @property float|null $PropertyValue Property Value
 * @property int|null $PropertyValueOption Property Value Option
 * @property CarbonImmutable|null $StartDate Start date of the date range during which this percentage is valid
 */
class CommercialBuildingValue extends Entity
{
    public const string PATH = 'assets/CommercialBuildingValues';

    public const array METHODS = ['GET'];

    public const ?string SCOPE = 'financial-assets';

    public const array TYPES = [
        'ID' => 'guid',
        'Asset' => 'guid',
        'Created' => 'datetime',
        'Creator' => 'guid',
        'CreatorFullName' => 'string',
        'Division' => 'int',
        'EndDate' => 'datetime',
        'LineNumber' => 'int',
        'MinimumValue' => 'float',
        'Modified' => 'datetime',
        'Modifier' => 'guid',
        'ModifierFullName' => 'string',
        'PropertyValue' => 'float',
        'PropertyValueOption' => 'int',
        'StartDate' => 'datetime',
    ];
}
