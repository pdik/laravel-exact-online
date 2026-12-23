<?php

declare(strict_types=1);

namespace Pdik\ExactOnline\Entities\Mailbox;

use Pdik\ExactOnline\Entities\Entity;

/**
 * /api/v1/{division}/mailbox/MailMessageAttachments (GET, POST)
 *
 * @see https://start.exactonline.nl/docs/HlpRestAPIResourcesDetails.aspx?name=MailboxMailMessageAttachments
 *
 * @property string|null $ID Primary key
 * @property string|null $Attachment For performance reasons Attachment is Write-Only. The blob can be downloaded using the supplied Url
 * @property string|null $AttachmentFileExtension File extension of attachment
 * @property string|null $AttachmentFileName File name of attachment
 * @property int|null $FileSize File size
 * @property string|null $MailMessageID Reference to Mail message
 * @property string|null $RecipientAccount Reference to recipient account
 * @property string|null $SenderAccount Reference to sender account
 * @property int|null $Type Type of mail message attachment 0-Unknown 10-PDF 11-XML (ZUGFeRD) 20-UBL 2.0 21-SIB 22-Simplerinvoicing 1.0 23-PEPPOL 24-eFFF 25-Simplerinvo...
 * @property string|null $TypeDescription Description of Type
 * @property string|null $Url To get the file in its original format (xml, jpg, pdf, etc.) append &Download=1 to the url.
 */
class MailMessageAttachment extends Entity
{
    public const string PATH = 'mailbox/MailMessageAttachments';

    public const array METHODS = ['GET', 'POST'];

    public const ?string SCOPE = 'communication-mailboxes';

    public const bool WEBHOOK = true;

    public const array TYPES = [
        'ID' => 'guid',
        'Attachment' => 'binary',
        'AttachmentFileExtension' => 'string',
        'AttachmentFileName' => 'string',
        'FileSize' => 'int64',
        'MailMessageID' => 'guid',
        'RecipientAccount' => 'guid',
        'SenderAccount' => 'guid',
        'Type' => 'int',
        'TypeDescription' => 'string',
        'Url' => 'string',
    ];

    public const array REQUIRED = [
        'Attachment',
        'AttachmentFileName',
        'MailMessageID',
    ];

    public const array READ_ONLY = [
        'AttachmentFileExtension',
        'FileSize',
        'RecipientAccount',
        'SenderAccount',
        'TypeDescription',
        'Url',
    ];
}
