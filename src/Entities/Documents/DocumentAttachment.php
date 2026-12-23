<?php

declare(strict_types=1);

namespace Pdik\ExactOnline\Entities\Documents;

use Pdik\ExactOnline\Entities\Entity;

/**
 * /api/v1/{division}/documents/DocumentAttachments (GET, POST, DELETE)
 *
 * @see https://start.exactonline.nl/docs/HlpRestAPIResourcesDetails.aspx?name=DocumentsDocumentAttachments
 *
 * @property string|null $ID Primary key
 * @property string|null $Attachment Contains the attachment(Format: Base64 encoded)
 * @property string|null $Document Reference to the Document
 * @property string|null $FileName Filename of the attachment
 * @property float|null $FileSize File size of the attachment
 * @property string|null $Url Url of the attachment. To get the file in its original format (xml, jpg, pdf, etc.) append &Download=1 to the url.
 */
class DocumentAttachment extends Entity
{
    public const string PATH = 'documents/DocumentAttachments';

    public const array METHODS = ['GET', 'POST', 'DELETE'];

    public const ?string SCOPE = 'organization-documents';

    public const bool WEBHOOK = true;

    public const array TYPES = [
        'ID' => 'guid',
        'Attachment' => 'binary',
        'Document' => 'guid',
        'FileName' => 'string',
        'FileSize' => 'float',
        'Url' => 'string',
    ];

    public const array REQUIRED = [
        'Attachment',
        'Document',
        'FileName',
    ];

    public const array READ_ONLY = [
        'FileSize',
        'Url',
    ];
}
