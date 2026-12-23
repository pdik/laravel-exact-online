<?php

declare(strict_types=1);

namespace Pdik\ExactOnline\Entities\Read;

use Carbon\CarbonImmutable;
use Pdik\ExactOnline\Entities\Entity;

/**
 * /api/v1/{division}/read/sync/Sync/SyncTimestamp (GET)
 *
 * @see https://start.exactonline.nl/docs/HlpRestAPIResourcesDetails.aspx?name=ReadSyncSyncSyncTimestamp
 *
 * @property CarbonImmutable|null $Modified Last modified date
 * @property string|null $API Endpoint name of Sync API.
 * @property int|null $TimeStampAsBigInt Timestamp for Sync API
 */
class SyncTimestamp extends Entity
{
    public const string PATH = 'read/sync/Sync/SyncTimestamp';

    public const array METHODS = ['GET'];

    public const array KEY = ['Modified'];

    public const ?string SCOPE = 'organization-administration';

    public const array TYPES = [
        'Modified' => 'datetime',
        'API' => 'string',
        'TimeStampAsBigInt' => 'int64',
    ];
}
