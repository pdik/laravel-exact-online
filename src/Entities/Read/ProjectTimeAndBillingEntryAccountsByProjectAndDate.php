<?php

declare(strict_types=1);

namespace Pdik\ExactOnline\Entities\Read;

use Pdik\ExactOnline\Entities\Entity;

/**
 * /api/v1/{division}/read/project/TimeAndBillingEntryAccountsByProjectAndDate (GET)
 *
 * @see https://start.exactonline.nl/docs/HlpRestAPIResourcesDetails.aspx?name=ReadProjectTimeAndBillingEntryAccountsByProjectAndDate
 *
 * @property string|null $AccountId ID of account used for entries
 * @property string|null $AccountName Name of account
 */
class ProjectTimeAndBillingEntryAccountsByProjectAndDate extends Entity
{
    public const string PATH = 'read/project/TimeAndBillingEntryAccountsByProjectAndDate';

    public const array METHODS = ['GET'];

    public const array KEY = ['AccountId'];

    public const ?string SCOPE = 'projects-billing';

    public const array TYPES = [
        'AccountId' => 'guid',
        'AccountName' => 'string',
    ];
}
