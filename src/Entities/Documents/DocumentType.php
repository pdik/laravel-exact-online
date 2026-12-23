<?php

declare(strict_types=1);

namespace Pdik\ExactOnline\Entities\Documents;

use Carbon\CarbonImmutable;
use Pdik\ExactOnline\Entities\Entity;

/**
 * /api/v1/{division}/documents/DocumentTypes (GET)
 *
 * @see https://start.exactonline.nl/docs/HlpRestAPIResourcesDetails.aspx?name=DocumentsDocumentTypes
 *
 * @property int|null $ID Primary key
 * @property CarbonImmutable|null $Created Creation date
 * @property string|null $Description Document type description
 * @property bool|null $DocumentIsCreatable Indicates if documents of this type can be created
 * @property bool|null $DocumentIsDeletable Indicates if documents of this type can be deleted
 * @property bool|null $DocumentIsUpdatable Indicates if documents of this type can be updated
 * @property bool|null $DocumentIsViewable Indicates if documents of this type can be retrieved
 * @property CarbonImmutable|null $Modified Last modified date
 * @property int|null $TypeCategory ID of the document type category
 */
class DocumentType extends Entity
{
    public const string PATH = 'documents/DocumentTypes';

    public const array METHODS = ['GET'];

    public const ?string SCOPE = 'organization-documents';

    public const array TYPES = [
        'ID' => 'int',
        'Created' => 'datetime',
        'Description' => 'string',
        'DocumentIsCreatable' => 'bool',
        'DocumentIsDeletable' => 'bool',
        'DocumentIsUpdatable' => 'bool',
        'DocumentIsViewable' => 'bool',
        'Modified' => 'datetime',
        'TypeCategory' => 'int',
    ];
}
