<?php

declare(strict_types=1);

namespace Pdik\ExactOnline\Entities\Logistics;

use Pdik\ExactOnline\Entities\Entity;

/**
 * /api/v1/{division}/logistics/Units (GET)
 *
 * @see https://start.exactonline.nl/docs/HlpRestAPIResourcesDetails.aspx?name=LogisticsUnits
 *
 * @property string|null $ID Primary key
 * @property bool|null $Active Indicates whether a unit is in use
 * @property string|null $Code Unique code for the unit
 * @property string|null $Description Description
 * @property int|null $Division Division code
 * @property int|null $Main Indicates the main unit per division. Will be used when creating new item
 * @property string|null $TimeUnit If Type = 'T' (time) then this fields indicates the type of time frame. yy = Year, mm = Month, wk = Week, dd = Day, hh = Hour, mi = Minute,...
 * @property string|null $Type Type of unit. Type 'Time' is especially important for contracts.
 */
class Unit extends Entity
{
    public const string PATH = 'logistics/Units';

    public const array METHODS = ['GET'];

    public const ?string SCOPE = 'logistics-items';

    public const array TYPES = [
        'ID' => 'guid',
        'Active' => 'bool',
        'Code' => 'string',
        'Description' => 'string',
        'Division' => 'int',
        'Main' => 'int',
        'TimeUnit' => 'string',
        'Type' => 'string',
    ];
}
