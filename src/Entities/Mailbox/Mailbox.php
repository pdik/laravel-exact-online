<?php

declare(strict_types=1);

namespace Pdik\ExactOnline\Entities\Mailbox;

use Carbon\CarbonImmutable;
use Pdik\ExactOnline\Entities\Entity;

/**
 * /api/v1/{division}/mailbox/Mailboxes (GET, POST, PUT, DELETE)
 *
 * @see https://start.exactonline.nl/docs/HlpRestAPIResourcesDetails.aspx?name=MailboxMailboxes
 *
 * @property string|null $ID Primary key
 * @property string|null $Account The account this mailbox belongs to. Can be empty if the owner of the mailbox isn't an Exact Online customer yet
 * @property string|null $AccountName Name of Account
 * @property CarbonImmutable|null $Created Creation date
 * @property string|null $Creator User ID of creator
 * @property string|null $CreatorFullName Name of creator
 * @property string|null $Description Extra description of the mailbox
 * @property int|null $ForDivision Only used when this mailbox is used for one specific administration, for example invoices to this mailbox will only be booked in this admini...
 * @property string|null $ForDivisionDescription Description of ForDivision
 * @property string|null $Mailbox E-mail address-like format, for example johndoe(at)exactonline.nl
 * @property CarbonImmutable|null $Modified Last modified date
 * @property string|null $Modifier User ID of modifier
 * @property string|null $ModifierFullName Name of modifier
 * @property int|null $Publish Customers can decide if they want this mailbox to be visible by all. i.e. some other customer can see this in address maintenance for digita...
 * @property int|null $Type Type of mailbox: 0-Unknown, 1-Exact, 2-Government, 3-Manual input
 * @property CarbonImmutable|null $ValidFrom Date that this mailbox became valid
 * @property CarbonImmutable|null $ValidTo Date that this mailbox will not be valid anymore
 */
class Mailbox extends Entity
{
    public const string PATH = 'mailbox/Mailboxes';

    public const array METHODS = ['GET', 'POST', 'PUT', 'DELETE'];

    public const ?string SCOPE = 'communication-mailboxes';

    public const array TYPES = [
        'ID' => 'guid',
        'Account' => 'guid',
        'AccountName' => 'string',
        'Created' => 'datetime',
        'Creator' => 'guid',
        'CreatorFullName' => 'string',
        'Description' => 'string',
        'ForDivision' => 'int',
        'ForDivisionDescription' => 'string',
        'Mailbox' => 'string',
        'Modified' => 'datetime',
        'Modifier' => 'guid',
        'ModifierFullName' => 'string',
        'Publish' => 'int',
        'Type' => 'int',
        'ValidFrom' => 'datetime',
        'ValidTo' => 'datetime',
    ];

    public const array REQUIRED = [
        'Mailbox',
    ];

    public const array READ_ONLY = [
        'AccountName',
        'Created',
        'Creator',
        'CreatorFullName',
        'ForDivisionDescription',
        'Modified',
        'Modifier',
        'ModifierFullName',
    ];

    public const array CREATE_ONLY = [
        'ID',
    ];
}
