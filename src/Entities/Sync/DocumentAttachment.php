<?php

declare(strict_types=1);

namespace Pdik\ExactOnline\Entities\Sync;

use Pdik\ExactOnline\Entities\Entity;

/**
 * /api/v1/{division}/sync/Documents/DocumentAttachments (GET)
 *
 * @see https://start.exactonline.nl/docs/HlpRestAPIResourcesDetails.aspx?name=SyncDocumentsDocumentAttachments
 *
 * @property int|null $Timestamp Timestamp
 * @property string|null $Attachment Contains the attachment(Format: Base64 encoded) **For the Sync endpoint, Attachment will be always null**
 * @property string|null $Document Reference to the Document
 * @property string|null $FileName Filename of the attachment
 * @property float|null $FileSize File size of the attachment
 * @property string|null $ID Primary key
 * @property string|null $Url Url of the attachment. To get the file in its original format (xml, jpg, pdf, etc.) append &Download=1 to the url.
 */
class DocumentAttachment extends Entity
{
    public const string PATH = 'sync/Documents/DocumentAttachments';

    public const array METHODS = ['GET'];

    public const array KEY = ['Timestamp'];

    public const ?string SCOPE = 'organization-documents';

    public const array TYPES = [
        'Timestamp' => 'int64',
        'Attachment' => 'binary',
        'Document' => 'guid',
        'FileName' => 'string',
        'FileSize' => 'float',
        'ID' => 'guid',
        'Url' => 'string',
    ];
}
