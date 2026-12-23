<?php

declare(strict_types=1);

namespace Pdik\ExactOnline\Entities\Subscription;

use Pdik\ExactOnline\Entities\Entity;

/**
 * /api/v1/{division}/subscription/SubscriptionLineTypes (GET)
 *
 * @see https://start.exactonline.nl/docs/HlpRestAPIResourcesDetails.aspx?name=SubscriptionSubscriptionLineTypes
 *
 * @property int|null $ID Primary key
 * @property string|null $Description Description
 */
class SubscriptionLineType extends Entity
{
    public const string PATH = 'subscription/SubscriptionLineTypes';

    public const array METHODS = ['GET'];

    public const ?string SCOPE = 'sales-contracts';

    public const array TYPES = [
        'ID' => 'int',
        'Description' => 'string',
    ];
}
