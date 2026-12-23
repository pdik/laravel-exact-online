<?php

declare(strict_types=1);

namespace Pdik\ExactOnline\Entities\Crm;

use Pdik\ExactOnline\Entities\Entity;

/**
 * /api/v1/{division}/crm/LeadPurposes (GET)
 *
 * @see https://start.exactonline.nl/docs/HlpRestAPIResourcesDetails.aspx?name=CRMLeadPurposes
 *
 * @property string|null $ID
 * @property string|null $Code Code
 * @property string|null $Description Description
 */
class LeadPurpose extends Entity
{
    public const string PATH = 'crm/LeadPurposes';

    public const array METHODS = ['GET'];

    public const ?string SCOPE = 'crm-accounts';

    public const array TYPES = [
        'ID' => 'guid',
        'Code' => 'string',
        'Description' => 'string',
    ];
}
