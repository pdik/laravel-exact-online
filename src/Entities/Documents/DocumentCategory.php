<?php

declare(strict_types=1);

namespace Pdik\ExactOnline\Entities\Documents;

use Carbon\CarbonImmutable;
use Pdik\ExactOnline\Entities\Entity;

/**
 * /api/v1/{division}/documents/DocumentCategories (GET)
 *
 * @see https://start.exactonline.nl/docs/HlpRestAPIResourcesDetails.aspx?name=DocumentsDocumentCategories
 *
 * @property string|null $ID Primary key
 * @property CarbonImmutable|null $Created Creation date
 * @property string|null $Description Document category description
 * @property CarbonImmutable|null $Modified Last modified date
 */
class DocumentCategory extends Entity
{
    public const string PATH = 'documents/DocumentCategories';

    public const array METHODS = ['GET'];

    public const ?string SCOPE = 'organization-documents';

    public const array TYPES = [
        'ID' => 'guid',
        'Created' => 'datetime',
        'Description' => 'string',
        'Modified' => 'datetime',
    ];
}
