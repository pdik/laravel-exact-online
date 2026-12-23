<?php

declare(strict_types=1);

namespace Pdik\ExactOnline\Entities\Subscription;

use Carbon\CarbonImmutable;
use Pdik\ExactOnline\Entities\Entity;

/**
 * /api/v1/{division}/subscription/SubscriptionReasonCodes (GET)
 *
 * @see https://start.exactonline.nl/docs/HlpRestAPIResourcesDetails.aspx?name=SubscriptionSubscriptionReasonCodes
 *
 * @property string|null $ID The GUID id of the record
 * @property bool|null $Active Boolean values to indicate if the reason code is still active
 * @property string|null $Code Code of the reason of cancellation of the subscription
 * @property CarbonImmutable|null $Created Date and time of the creation of the reason of cancellation of the subscription record
 * @property string|null $Creator GUID id of the user that created the reason of cancellation of the subscription
 * @property string|null $CreatorFullName Full name of the user that created the reason of cancellation of the subscription
 * @property string|null $CustomField Custom field endpoint. Provided only for the Exact Online Premium users.
 * @property string|null $Description The description written for the cancellation of the subscription
 * @property int|null $Division The division that the record was created in
 * @property CarbonImmutable|null $Modified The date and time the record was modified
 * @property string|null $Modifier Guid id of the user that modified the reason of cancellation of the subscription record
 * @property string|null $ModifierFullName Full name of the user that modified the reason of cancellation of the subscription record
 * @property string|null $Notes Remarks written link to the reason of cancellation of the subscription
 */
class SubscriptionReasonCode extends Entity
{
    public const string PATH = 'subscription/SubscriptionReasonCodes';

    public const array METHODS = ['GET'];

    public const ?string SCOPE = 'sales-contracts';

    public const array TYPES = [
        'ID' => 'guid',
        'Active' => 'bool',
        'Code' => 'string',
        'Created' => 'datetime',
        'Creator' => 'guid',
        'CreatorFullName' => 'string',
        'CustomField' => 'string',
        'Description' => 'string',
        'Division' => 'int',
        'Modified' => 'datetime',
        'Modifier' => 'guid',
        'ModifierFullName' => 'string',
        'Notes' => 'string',
    ];
}
