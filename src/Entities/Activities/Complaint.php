<?php

declare(strict_types=1);

namespace Pdik\ExactOnline\Entities\Activities;

use Carbon\CarbonImmutable;
use Pdik\ExactOnline\Entities\Entity;
use Pdik\ExactOnline\Entities\Workflow\RequestAttachment;

/**
 * /api/v1/{division}/activities/Complaints (GET, POST)
 *
 * @see https://start.exactonline.nl/docs/HlpRestAPIResourcesDetails.aspx?name=ActivitiesComplaints
 *
 * @property string|null $ID The Primary key
 * @property string|null $Account The account that is related to the complaint
 * @property string|null $AccountName The name of the account
 * @property string|null $AssignedTo The user that the complaint is assigned to
 * @property string|null $AssignedToFullName The user name
 * @property list<RequestAttachment>|null $Attachments Attachments linked to the complaint
 * @property string|null $Complaint A short description of the complaint
 * @property string|null $Contact The contact person that is related to the complaint
 * @property string|null $ContactFullName The name of the contact person
 * @property CarbonImmutable|null $Created Creation date
 * @property string|null $Creator User ID of the creator
 * @property string|null $CreatorFullName Name of the creator
 * @property int|null $Division The division
 * @property string|null $Document The document that is linked to the complaint
 * @property string|null $DocumentSubject The subject of the document
 * @property int|null $HID The human readable key
 * @property CarbonImmutable|null $Modified Last modified date
 * @property string|null $Modifier User ID of the last modifier
 * @property string|null $ModifierFullName Name of the last modifier
 * @property CarbonImmutable|null $NextAction The date indicating by when the next action has to be taken
 * @property string|null $Notes The notes of the complaint
 * @property CarbonImmutable|null $ReceiptDate The date the complaint was received
 * @property int|null $Status Status: 0 = Void, 5 = Rejected, 10 = Draft, 20 = Open, 30 = Approved, 40 = Realized, 50 = Processed
 * @property string|null $StatusDescription The description of the status
 */
class Complaint extends Entity
{
    public const string PATH = 'activities/Complaints';

    public const array METHODS = ['GET', 'POST'];

    public const ?string SCOPE = 'organization-workflow';

    public const array TYPES = [
        'ID' => 'guid',
        'Account' => 'guid',
        'AccountName' => 'string',
        'AssignedTo' => 'guid',
        'AssignedToFullName' => 'string',
        'Complaint' => 'string',
        'Contact' => 'guid',
        'ContactFullName' => 'string',
        'Created' => 'datetime',
        'Creator' => 'guid',
        'CreatorFullName' => 'string',
        'Division' => 'int',
        'Document' => 'guid',
        'DocumentSubject' => 'string',
        'HID' => 'int',
        'Modified' => 'datetime',
        'Modifier' => 'guid',
        'ModifierFullName' => 'string',
        'NextAction' => 'datetime',
        'Notes' => 'string',
        'ReceiptDate' => 'datetime',
        'Status' => 'int',
        'StatusDescription' => 'string',
    ];

    public const array RELATIONS = [
        'Attachments' => RequestAttachment::class,
    ];

    public const array READ_ONLY = [
        'AccountName',
        'Attachments',
        'ContactFullName',
        'Created',
        'Creator',
        'CreatorFullName',
        'Division',
        'Modified',
        'Modifier',
        'ModifierFullName',
        'Status',
        'StatusDescription',
    ];
}
