<?php

declare(strict_types=1);

namespace Pdik\ExactOnline\Entities\Workflow;

use Pdik\ExactOnline\Entities\Entity;

/**
 * /api/v1/beta/{division}/workflow/RequestAttachments (GET) [beta]
 *
 * @see https://start.exactonline.nl/docs/HlpRestAPIResourcesDetails.aspx?name=WorkflowRequestAttachments
 *
 * @property string|null $ID Primary key
 * @property int|null $Division The division
 * @property string|null $DownloadUrl To get the file in its original format (xml, jpg, pdf, etc.) append &Download=1 to the url.
 * @property string|null $FileName Filename of the attachment
 * @property float|null $FileSize File size of the attachment
 * @property string|null $Request The request this attachment is linked to
 */
class RequestAttachment extends Entity
{
    public const string PATH = 'workflow/RequestAttachments';

    public const array METHODS = ['GET'];

    public const ?string SCOPE = 'organization-workflow';

    public const bool BETA = true;

    public const string PREFIX = 'beta/{division}/';

    public const array TYPES = [
        'ID' => 'guid',
        'Division' => 'int',
        'DownloadUrl' => 'string',
        'FileName' => 'string',
        'FileSize' => 'float',
        'Request' => 'guid',
    ];
}
