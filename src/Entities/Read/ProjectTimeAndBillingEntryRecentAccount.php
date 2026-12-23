<?php

declare(strict_types=1);

namespace Pdik\ExactOnline\Entities\Read;

use Carbon\CarbonImmutable;
use Pdik\ExactOnline\Entities\Entity;

/**
 * /api/v1/{division}/read/project/TimeAndBillingEntryRecentAccounts (GET)
 *
 * @see https://start.exactonline.nl/docs/HlpRestAPIResourcesDetails.aspx?name=ReadProjectTimeAndBillingEntryRecentAccounts
 *
 * @property string|null $AccountId Guid ID of the account used for hour entries
 * @property string|null $AccountName Name of account
 * @property CarbonImmutable|null $DateLastUsed The last date that the account has been used for hour entry
 */
class ProjectTimeAndBillingEntryRecentAccount extends Entity
{
    public const string PATH = 'read/project/TimeAndBillingEntryRecentAccounts';

    public const array METHODS = ['GET'];

    public const array KEY = ['AccountId'];

    public const ?string SCOPE = 'projects-billing';

    public const array TYPES = [
        'AccountId' => 'guid',
        'AccountName' => 'string',
        'DateLastUsed' => 'datetime',
    ];
}
