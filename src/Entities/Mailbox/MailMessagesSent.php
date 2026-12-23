<?php

declare(strict_types=1);

namespace Pdik\ExactOnline\Entities\Mailbox;

use Carbon\CarbonImmutable;
use Pdik\ExactOnline\Entities\Entity;

/**
 * /api/v1/{division}/mailbox/MailMessagesSent (GET, POST)
 *
 * @see https://start.exactonline.nl/docs/HlpRestAPIResourcesDetails.aspx?name=MailboxMailMessagesSent
 *
 * @property string|null $ID The primary key of the mail message.
 * @property string|null $Bank Bank to/from which the mail message is sent/received. This is only used for mail messages of type 'Bank'. It has an attachment containing th...
 * @property string|null $BankAccount Bank account for which the mail message is sent. This is only used for mail messages of type 'Bank'. It has an attachment containing the ban...
 * @property string|null $Country Country code
 * @property CarbonImmutable|null $Created The date and time on which the mail message was created.
 * @property string|null $Creator The user ID of the creator of the mail message.
 * @property string|null $CreatorFullName The name of the creator of the mail message.
 * @property int|null $ForDivision Administration from which the mail message is sent. This is only used for mail messages of type 'Bank'.
 * @property CarbonImmutable|null $Modified The date and time the mail message was last modified.
 * @property string|null $Modifier The ID of the user that last modified the mail message.
 * @property string|null $ModifierFullName The name of the user that last modified the mail message.
 * @property int|null $Operation = Purchase invoice without details
 * @property string|null $OriginalMessage Provides a link to another mail message (Kirean scan service).
 * @property string|null $OriginalMessageSubject The subject of the original message.
 * @property string|null $PartnerKey The key of the application that created the message. It is filled with a fixed value when created from within Exact Online.
 * @property float|null $Quantity The number of lines of the returned mail message attachment (Kirean scan service).
 * @property string|null $RecipientAccount Reference to the account that is receiving this mail message.
 * @property int|null $RecipientDeleted Indicates whether the recipient deleted this message. If this is the case the recipient can't see it anymore and the sender can actually del...
 * @property string|null $RecipientMailbox The mailbox address of the recipient.
 * @property string|null $RecipientMailboxDescription The description of the mailbox of the recipient.
 * @property string|null $RecipientMailboxID The mailbox ID of the recipient. The owner of this mailbox will see the message in the inbox.
 * @property int|null $RecipientStatus = In process
 * @property string|null $RecipientStatusDescription The description of the recipient status in English.
 * @property string|null $SenderAccount Reference to the account of the sender.
 * @property CarbonImmutable|null $SenderDateSent Date the message was sent. By default this is the date the message is created. It can be an earlier date when the mail message is imported f...
 * @property int|null $SenderDeleted Indicates whether the sender deleted the message. This means the sender can't see it anymore and the recipient can actually delete it.
 * @property string|null $SenderIPAddress The IP address of the sender.
 * @property string|null $SenderMailbox The mailbox address of the sender. The owner of this mailbox will see the message in the sent items.
 * @property string|null $SenderMailboxDescription The description of the sender mailbox.
 * @property string|null $SenderMailboxID The mailbox ID of the sender. The owner of this mailbox will see the message in the sent items.
 * @property string|null $SkipRecipientMailBoxAddressOverride Skip Recipient MailBoxAddress Override for Scanning service
 * @property string|null $Subject The subject of the mail message.
 * @property string|null $SynchronizationCode Provides a link between Exact Online and the banks.
 * @property int|null $Type = Invitation
 */
class MailMessagesSent extends Entity
{
    public const string PATH = 'mailbox/MailMessagesSent';

    public const array METHODS = ['GET', 'POST'];

    public const ?string SCOPE = 'communication-mailboxes';

    public const bool WEBHOOK = true;

    public const array TYPES = [
        'ID' => 'guid',
        'Bank' => 'guid',
        'BankAccount' => 'string',
        'Country' => 'string',
        'Created' => 'datetime',
        'Creator' => 'guid',
        'CreatorFullName' => 'string',
        'ForDivision' => 'int',
        'Modified' => 'datetime',
        'Modifier' => 'guid',
        'ModifierFullName' => 'string',
        'Operation' => 'int',
        'OriginalMessage' => 'guid',
        'OriginalMessageSubject' => 'string',
        'PartnerKey' => 'guid',
        'Quantity' => 'float',
        'RecipientAccount' => 'guid',
        'RecipientDeleted' => 'int',
        'RecipientMailbox' => 'string',
        'RecipientMailboxDescription' => 'string',
        'RecipientMailboxID' => 'guid',
        'RecipientStatus' => 'int',
        'RecipientStatusDescription' => 'string',
        'SenderAccount' => 'guid',
        'SenderDateSent' => 'datetime',
        'SenderDeleted' => 'int',
        'SenderIPAddress' => 'string',
        'SenderMailbox' => 'string',
        'SenderMailboxDescription' => 'string',
        'SenderMailboxID' => 'guid',
        'SkipRecipientMailBoxAddressOverride' => 'string',
        'Subject' => 'string',
        'SynchronizationCode' => 'string',
        'Type' => 'int',
    ];

    public const array REQUIRED = [
        'RecipientMailboxID',
        'SenderMailboxID',
        'Subject',
    ];

    public const array READ_ONLY = [
        'Created',
        'Creator',
        'CreatorFullName',
        'Modified',
        'Modifier',
        'ModifierFullName',
        'OriginalMessageSubject',
        'RecipientAccount',
        'RecipientMailbox',
        'RecipientMailboxDescription',
        'RecipientStatusDescription',
        'SenderAccount',
        'SenderMailbox',
        'SenderMailboxDescription',
    ];
}
