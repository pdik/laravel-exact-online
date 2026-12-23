<?php

declare(strict_types=1);

namespace Pdik\ExactOnline\Entities\Read;

use Carbon\CarbonImmutable;
use Pdik\ExactOnline\Entities\Entity;

/**
 * /api/v1/{division}/read/project/TimeAndBillingEntryRecentHourCostTypes (GET)
 *
 * @see https://start.exactonline.nl/docs/HlpRestAPIResourcesDetails.aspx?name=ReadProjectTimeAndBillingEntryRecentHourCostTypes
 *
 * @property string|null $ItemId Guid ID of the item used for hour entries
 * @property CarbonImmutable|null $DateLastUsed The last date that the item has been used for hour entry
 * @property bool|null $IsValid Optional property indicating if the type is still valid for new entries. Can be used to show valid defaults
 * @property string|null $ItemCode Code of the item
 * @property string|null $ItemDescription Description of item
 */
class ProjectTimeAndBillingEntryRecentHourCostType extends Entity
{
    public const string PATH = 'read/project/TimeAndBillingEntryRecentHourCostTypes';

    public const array METHODS = ['GET'];

    public const array KEY = ['ItemId'];

    public const ?string SCOPE = 'projects-billing';

    public const array TYPES = [
        'ItemId' => 'guid',
        'DateLastUsed' => 'datetime',
        'IsValid' => 'bool',
        'ItemCode' => 'string',
        'ItemDescription' => 'string',
    ];
}
