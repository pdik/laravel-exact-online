<?php

declare(strict_types=1);

namespace Pdik\ExactOnline\Entities\Read;

use Pdik\ExactOnline\Entities\Entity;

/**
 * /api/v1/{division}/read/crm/AccountDocumentsCount (GET)
 *
 * @see https://start.exactonline.nl/docs/HlpRestAPIResourcesDetails.aspx?name=ReadCRMAccountDocumentsCount
 */
class CrmAccountDocumentsCount extends Entity
{
    public const string PATH = 'read/crm/AccountDocumentsCount';

    public const array METHODS = ['GET'];

    public const array KEY = [];

    public const ?string SCOPE = 'organization-documents';

    public const array TYPES = [];
}
