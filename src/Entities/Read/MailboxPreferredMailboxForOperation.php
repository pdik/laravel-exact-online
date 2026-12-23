<?php

declare(strict_types=1);

namespace Pdik\ExactOnline\Entities\Read;

use Carbon\CarbonImmutable;
use Pdik\ExactOnline\Entities\Entity;

/**
 * /api/v1/{division}/read/mailbox/PreferredMailboxForOperation (GET)
 *
 * @see https://start.exactonline.nl/docs/HlpRestAPIResourcesDetails.aspx?name=ReadMailboxPreferredMailboxForOperation
 *
 * @property string|null $ID Primary key
 * @property CarbonImmutable|null $Created Creation date
 * @property string|null $Creator User ID of creator
 * @property string|null $Description Extra description of the mailbox
 * @property int|null $ForDivision Only used when this mailbox is used for one specific administration, for example invoices to this mailbox will only be booked in this admini...
 * @property bool|null $IsScanServiceMailbox Indicates whether this service is used for messages returned by the scanning service
 * @property string|null $Mailbox E-mail address-like format, for example johndoe(at)exactonline.nl
 * @property CarbonImmutable|null $Modified Last modified date
 * @property string|null $Modifier User ID of modifier
 * @property CarbonImmutable|null $ValidFrom Date that this mailbox became valid
 * @property CarbonImmutable|null $ValidTo Date that this mailbox will not be valid anymore
 */
class MailboxPreferredMailboxForOperation extends Entity
{
    public const string PATH = 'read/mailbox/PreferredMailboxForOperation';

    public const array METHODS = ['GET'];

    public const ?string SCOPE = 'communication-mailboxes';

    public const array TYPES = [
        'ID' => 'guid',
        'Created' => 'datetime',
        'Creator' => 'guid',
        'Description' => 'string',
        'ForDivision' => 'int',
        'IsScanServiceMailbox' => 'bool',
        'Mailbox' => 'string',
        'Modified' => 'datetime',
        'Modifier' => 'guid',
        'ValidFrom' => 'datetime',
        'ValidTo' => 'datetime',
    ];
}
