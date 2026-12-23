<?php

declare(strict_types=1);

namespace Pdik\ExactOnline\Entities\Documents;

use Carbon\CarbonImmutable;
use Pdik\ExactOnline\Entities\Entity;

/**
 * /api/v1/{division}/documents/DocumentTypeFolders (GET, POST, PUT, DELETE)
 *
 * @see https://start.exactonline.nl/docs/HlpRestAPIResourcesDetails.aspx?name=DocumentsDocumentTypeFolders
 *
 * @property string|null $ID
 * @property CarbonImmutable|null $Created Date created
 * @property string|null $Creator User id of creator
 * @property int|null $Division Division code
 * @property string|null $DocumentFolder Folder to which document type is linked
 * @property int|null $DocumentType Code of document type which is linked to folder
 * @property CarbonImmutable|null $Modified Date Modified
 * @property string|null $Modifier User id of modifier
 */
class DocumentTypeFolder extends Entity
{
    public const string PATH = 'documents/DocumentTypeFolders';

    public const array METHODS = ['GET', 'POST', 'PUT', 'DELETE'];

    public const ?string SCOPE = 'organization-documents';

    public const array TYPES = [
        'ID' => 'guid',
        'Created' => 'datetime',
        'Creator' => 'guid',
        'Division' => 'int',
        'DocumentFolder' => 'guid',
        'DocumentType' => 'int',
        'Modified' => 'datetime',
        'Modifier' => 'guid',
    ];

    public const array READ_ONLY = [
        'Division',
    ];

    public const array CREATE_ONLY = [
        'ID',
    ];
}
