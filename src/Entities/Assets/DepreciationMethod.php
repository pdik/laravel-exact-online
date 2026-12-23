<?php

declare(strict_types=1);

namespace Pdik\ExactOnline\Entities\Assets;

use Carbon\CarbonImmutable;
use Pdik\ExactOnline\Entities\Entity;

/**
 * /api/v1/{division}/assets/DepreciationMethods (GET, POST, PUT, DELETE)
 *
 * @see https://start.exactonline.nl/docs/HlpRestAPIResourcesDetails.aspx?name=AssetsDepreciationMethods
 *
 * @property string|null $ID Primary key
 * @property float|null $Amount When the method is fixed amount, this is the periodic depreciation amount
 * @property string|null $Code Code of the depreciation method
 * @property CarbonImmutable|null $Created Creation date
 * @property string|null $Creator User ID of creator
 * @property string|null $CreatorFullName Name of creator
 * @property string|null $DepreciationInterval Describes the periodic interval
 * @property string|null $Description Description of the method
 * @property int|null $Division Division code
 * @property float|null $MaxPercentage Indicates the maximum value when using depreciation type degressive to linear
 * @property CarbonImmutable|null $Modified Last modified date
 * @property string|null $Modifier User ID of modifier
 * @property string|null $ModifierFullName Name of modifier
 * @property float|null $Percentage Degressive percentage for methods: 10 - Degressive to linear, 11 - Degressive (fixed perc. of book value), 12 - Degressive to linear (Belgiu...
 * @property float|null $Percentage2 Linear percentage for methods: 10 - Degressive to linear, 3 - Linear depreciation (Belgium & Luxembourg only), 12 - Degressive to linear (Be...
 * @property int|null $Periods The total number of periods for the depreciation method. Used in combination with depreciation interval: only used when interval is periodic
 * @property int|null $Type The actual type of deprecation, such as lineair or degressive. The periodic amounts are based on this type, in combination with other fields...
 * @property string|null $TypeDescription Description of Type
 * @property int|null $Years Determines the total number of years for the depreciation method. Used in combination with depreciation interval: only used when interval is...
 */
class DepreciationMethod extends Entity
{
    public const string PATH = 'assets/DepreciationMethods';

    public const array METHODS = ['GET', 'POST', 'PUT', 'DELETE'];

    public const ?string SCOPE = 'financial-assets';

    public const array TYPES = [
        'ID' => 'guid',
        'Amount' => 'float',
        'Code' => 'string',
        'Created' => 'datetime',
        'Creator' => 'guid',
        'CreatorFullName' => 'string',
        'DepreciationInterval' => 'string',
        'Description' => 'string',
        'Division' => 'int',
        'MaxPercentage' => 'float',
        'Modified' => 'datetime',
        'Modifier' => 'guid',
        'ModifierFullName' => 'string',
        'Percentage' => 'float',
        'Percentage2' => 'float',
        'Periods' => 'int',
        'Type' => 'int',
        'TypeDescription' => 'string',
        'Years' => 'int',
    ];

    public const array REQUIRED = [
        'Code',
        'Description',
    ];

    public const array READ_ONLY = [
        'Created',
        'Creator',
        'CreatorFullName',
        'Division',
        'Modified',
        'Modifier',
        'ModifierFullName',
        'TypeDescription',
    ];

    public const array CREATE_ONLY = [
        'ID',
    ];
}
