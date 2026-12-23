<?php

declare(strict_types=1);

namespace Pdik\ExactOnline\Entities\Activities;

use Carbon\CarbonImmutable;
use Pdik\ExactOnline\Entities\Entity;
use Pdik\ExactOnline\Entities\Workflow\RequestAttachment;

/**
 * /api/v1/{division}/activities/CommunicationNotes (GET, POST)
 *
 * @see https://start.exactonline.nl/docs/HlpRestAPIResourcesDetails.aspx?name=ActivitiesCommunicationNotes
 *
 * @property string|null $ID The Primary key
 * @property string|null $Account The account that is related to the communication note
 * @property string|null $AccountName The name of the account
 * @property list<RequestAttachment>|null $Attachments Attachments linked to the communication note
 * @property string|null $Campaign The campaign linked to the communication note
 * @property string|null $CampaignDescription Description of the campaign
 * @property string|null $Contact The contact person that is related to the communication note
 * @property string|null $ContactFullName The name of the contact person
 * @property CarbonImmutable|null $Created Creation date
 * @property string|null $Creator User ID of the creator
 * @property string|null $CreatorFullName Name of the creator
 * @property CarbonImmutable|null $Date The date
 * @property int|null $Division The division
 * @property string|null $Document The document that is linked to the communication note
 * @property string|null $DocumentSubject The subject of the document
 * @property int|null $HID The human readable key
 * @property CarbonImmutable|null $Modified Last modified date
 * @property string|null $Modifier User ID of the last modifier
 * @property string|null $ModifierFullName Name of the last modifier
 * @property string|null $Notes The notes of the communication note
 * @property string|null $Opportunity The opportunity linked to the communication note
 * @property string|null $OpportunityName The name of the opportunity
 * @property int|null $Status Status: 0 = Void, 5 = Rejected, 10 = Draft, 20 = Open, 30 = Approved, 40 = Realized, 50 = Processed
 * @property string|null $StatusDescription The description of the status
 * @property string|null $Subject A short description of the communication note
 * @property string|null $User The user that the communication note is assigned to
 * @property string|null $UserFullName The user name
 */
class CommunicationNote extends Entity
{
    public const string PATH = 'activities/CommunicationNotes';

    public const array METHODS = ['GET', 'POST'];

    public const ?string SCOPE = 'organization-workflow';

    public const array TYPES = [
        'ID' => 'guid',
        'Account' => 'guid',
        'AccountName' => 'string',
        'Campaign' => 'guid',
        'CampaignDescription' => 'string',
        'Contact' => 'guid',
        'ContactFullName' => 'string',
        'Created' => 'datetime',
        'Creator' => 'guid',
        'CreatorFullName' => 'string',
        'Date' => 'datetime',
        'Division' => 'int',
        'Document' => 'guid',
        'DocumentSubject' => 'string',
        'HID' => 'int',
        'Modified' => 'datetime',
        'Modifier' => 'guid',
        'ModifierFullName' => 'string',
        'Notes' => 'string',
        'Opportunity' => 'guid',
        'OpportunityName' => 'string',
        'Status' => 'int',
        'StatusDescription' => 'string',
        'Subject' => 'string',
        'User' => 'guid',
        'UserFullName' => 'string',
    ];

    public const array RELATIONS = [
        'Attachments' => RequestAttachment::class,
    ];

    public const array READ_ONLY = [
        'AccountName',
        'Attachments',
        'CampaignDescription',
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
