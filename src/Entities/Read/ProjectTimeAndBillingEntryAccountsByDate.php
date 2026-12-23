<?php

declare(strict_types=1);

namespace Pdik\ExactOnline\Entities\Read;

use Pdik\ExactOnline\Entities\Entity;

/**
 * /api/v1/{division}/read/project/TimeAndBillingEntryAccountsByDate (GET)
 *
 * @see https://start.exactonline.nl/docs/HlpRestAPIResourcesDetails.aspx?name=ReadProjectTimeAndBillingEntryAccountsByDate
 *
 * @property string|null $AccountId ID of account used for entries
 * @property string|null $AccountName Name of account
 */
class ProjectTimeAndBillingEntryAccountsByDate extends Entity
{
    public const string PATH = 'read/project/TimeAndBillingEntryAccountsByDate';

    public const array METHODS = ['GET'];

    public const array KEY = ['AccountId'];

    public const ?string SCOPE = 'projects-billing';

    public const array TYPES = [
        'AccountId' => 'guid',
        'AccountName' => 'string',
    ];
}
