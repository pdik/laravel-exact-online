<?php

declare(strict_types=1);

namespace Pdik\ExactOnline\Entities\Documents;

use Pdik\ExactOnline\Entities\Entity;

/**
 * /api/v1/{division}/documents/GetSharePointDocumentUrl (GET)
 *
 * @see https://start.exactonline.nl/docs/HlpRestAPIResourcesDetails.aspx?name=DocumentsGetSharePointDocumentUrl
 */
class GetSharePointDocumentUrl extends Entity
{
    public const string PATH = 'documents/GetSharePointDocumentUrl';

    public const array METHODS = ['GET'];

    public const array KEY = [];

    public const ?string SCOPE = 'organization-documents';

    public const array TYPES = [];
}
