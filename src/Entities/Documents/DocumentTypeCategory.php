<?php

declare(strict_types=1);

namespace Pdik\ExactOnline\Entities\Documents;

use Carbon\CarbonImmutable;
use Pdik\ExactOnline\Entities\Entity;

/**
 * /api/v1/{division}/documents/DocumentTypeCategories (GET)
 *
 * @see https://start.exactonline.nl/docs/HlpRestAPIResourcesDetails.aspx?name=DocumentsDocumentTypeCategories
 *
 * @property int|null $ID Primary key
 * @property CarbonImmutable|null $Created Creation date
 * @property string|null $Description Document category type description
 * @property CarbonImmutable|null $Modified Last modified date
 */
class DocumentTypeCategory extends Entity
{
    public const string PATH = 'documents/DocumentTypeCategories';

    public const array METHODS = ['GET'];

    public const ?string SCOPE = 'organization-documents';

    public const array TYPES = [
        'ID' => 'int',
        'Created' => 'datetime',
        'Description' => 'string',
        'Modified' => 'datetime',
    ];
}
