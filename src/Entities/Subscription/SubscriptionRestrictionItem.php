<?php

declare(strict_types=1);

namespace Pdik\ExactOnline\Entities\Subscription;

use Carbon\CarbonImmutable;
use Pdik\ExactOnline\Entities\Entity;

/**
 * /api/v1/{division}/subscription/SubscriptionRestrictionItems (GET, POST, DELETE)
 *
 * @see https://start.exactonline.nl/docs/HlpRestAPIResourcesDetails.aspx?name=SubscriptionSubscriptionRestrictionItems
 *
 * @property string|null $ID Primary key
 * @property CarbonImmutable|null $Created Date and time when the subscription restriction was created
 * @property string|null $Creator ID of user that created the subscription restriction
 * @property string|null $CreatorFullName Full name of user that created the subscription restriction
 * @property int|null $Division Division code
 * @property string|null $Item Id of item linked to the subscription restriction
 * @property string|null $ItemCode Code of item that linked to the subscription restriction
 * @property string|null $ItemDescription Description of item that linked to the subscription restriction
 * @property CarbonImmutable|null $Modified Last modified date of subscription restriction
 * @property string|null $Modifier ID of last user that modified the subscription restriction
 * @property string|null $ModifierFullName Full name of last user that modified the subscription restriction
 * @property string|null $Subscription Subscription ID that the restriction is referenced to
 * @property string|null $SubscriptionDescription Subscription description that the restriction is referenced to
 * @property int|null $SubscriptionNumber Subscription number that the restriction is referenced to
 */
class SubscriptionRestrictionItem extends Entity
{
    public const string PATH = 'subscription/SubscriptionRestrictionItems';

    public const array METHODS = ['GET', 'POST', 'DELETE'];

    public const ?string SCOPE = 'sales-contracts';

    public const array TYPES = [
        'ID' => 'guid',
        'Created' => 'datetime',
        'Creator' => 'guid',
        'CreatorFullName' => 'string',
        'Division' => 'int',
        'Item' => 'guid',
        'ItemCode' => 'string',
        'ItemDescription' => 'string',
        'Modified' => 'datetime',
        'Modifier' => 'guid',
        'ModifierFullName' => 'string',
        'Subscription' => 'guid',
        'SubscriptionDescription' => 'string',
        'SubscriptionNumber' => 'int',
    ];

    public const array REQUIRED = [
        'Subscription',
    ];

    public const array READ_ONLY = [
        'Created',
        'Creator',
        'CreatorFullName',
        'Division',
        'ItemCode',
        'ItemDescription',
        'Modified',
        'Modifier',
        'ModifierFullName',
        'SubscriptionDescription',
        'SubscriptionNumber',
    ];
}
