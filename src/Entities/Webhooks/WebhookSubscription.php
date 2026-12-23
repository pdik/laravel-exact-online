<?php

declare(strict_types=1);

namespace Pdik\ExactOnline\Entities\Webhooks;

use Carbon\CarbonImmutable;
use Pdik\ExactOnline\Entities\Entity;

/**
 * /api/v1/{division}/webhooks/WebhookSubscriptions (GET, POST, PUT, DELETE)
 *
 * @see https://start.exactonline.nl/docs/HlpRestAPIResourcesDetails.aspx?name=WebhooksWebhookSubscriptions
 *
 * @property string|null $ID Primary key
 * @property string|null $CallbackURL Callback URL endpoint
 * @property string|null $ClientID OAuth client Id
 * @property CarbonImmutable|null $Created Creation date
 * @property string|null $Creator User ID of creator
 * @property string|null $CreatorFullName Name of creator
 * @property string|null $Description Description of the OAuth Client
 * @property int|null $Division Division code
 * @property bool|null $IsInstant Enable instant delivery (only supported for topic 'GoodsDeliveries'). For any other topic, return an error.
 * @property string|null $Topic Webhook subscription topic, e.g.: Accounts, Items, StockPositions
 * @property string|null $UserID Subscribing User ID
 */
class WebhookSubscription extends Entity
{
    public const string PATH = 'webhooks/WebhookSubscriptions';

    public const array METHODS = ['GET', 'POST', 'PUT', 'DELETE'];

    public const ?string SCOPE = 'organization-administration';

    public const array TYPES = [
        'ID' => 'guid',
        'CallbackURL' => 'string',
        'ClientID' => 'guid',
        'Created' => 'datetime',
        'Creator' => 'guid',
        'CreatorFullName' => 'string',
        'Description' => 'string',
        'Division' => 'int',
        'IsInstant' => 'bool',
        'Topic' => 'string',
        'UserID' => 'guid',
    ];

    public const array REQUIRED = [
        'CallbackURL',
        'Topic',
    ];

    public const array READ_ONLY = [
        'ClientID',
        'Created',
        'Creator',
        'CreatorFullName',
        'Description',
        'Division',
    ];

    public const array CREATE_ONLY = [
        'ID',
    ];
}
