<?php

declare(strict_types=1);

namespace Pdik\ExactOnline\Entities\Read;

use Pdik\ExactOnline\Entities\Entity;

/**
 * /api/v1/{division}/read/crm/OpportunityDocumentsCount (GET)
 *
 * @see https://start.exactonline.nl/docs/HlpRestAPIResourcesDetails.aspx?name=ReadCRMOpportunityDocumentsCount
 */
class CrmOpportunityDocumentsCount extends Entity
{
    public const string PATH = 'read/crm/OpportunityDocumentsCount';

    public const array METHODS = ['GET'];

    public const array KEY = [];

    public const ?string SCOPE = 'crm-opportunities';

    public const array TYPES = [];
}
