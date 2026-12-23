<?php

declare(strict_types=1);

namespace Pdik\ExactOnline\Entities\Read;

use Pdik\ExactOnline\Entities\Entity;

/**
 * /api/v1/{division}/read/crm/DocumentsAttachments (GET)
 *
 * @see https://start.exactonline.nl/docs/HlpRestAPIResourcesDetails.aspx?name=ReadCRMDocumentsAttachments
 *
 * @property string|null $ID Primary key
 * @property string|null $AttachmentFileName Filename of the attachment
 * @property float|null $AttachmentFileSize File size of the attachment
 * @property string|null $AttachmentUrl Url for downloading the attachment. To get the file in its original format (xml, jpg, pdf, etc.) append &Download=1 to the url.
 * @property bool|null $CanShowInWebView
 */
class CrmDocumentsAttachment extends Entity
{
    public const string PATH = 'read/crm/DocumentsAttachments';

    public const array METHODS = ['GET'];

    public const ?string SCOPE = 'organization-documents';

    public const array TYPES = [
        'ID' => 'guid',
        'AttachmentFileName' => 'string',
        'AttachmentFileSize' => 'float',
        'AttachmentUrl' => 'string',
        'CanShowInWebView' => 'bool',
    ];
}
