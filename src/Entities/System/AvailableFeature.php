<?php

declare(strict_types=1);

namespace Pdik\ExactOnline\Entities\System;

use Pdik\ExactOnline\Entities\Entity;

/**
 * /api/v1/{division}/system/AvailableFeatures (GET)
 *
 * @see https://start.exactonline.nl/docs/HlpRestAPIResourcesDetails.aspx?name=SystemSystemAvailableFeatures
 *
 * @property int|null $ID The ID of the feature.
 * @property string|null $Description The description of the feature.
 */
class AvailableFeature extends Entity
{
    public const string PATH = 'system/AvailableFeatures';

    public const array METHODS = ['GET'];

    public const ?string SCOPE = 'organization-administration';

    public const array TYPES = [
        'ID' => 'int',
        'Description' => 'string',
    ];
}
