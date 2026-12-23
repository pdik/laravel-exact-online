<?php

declare(strict_types=1);

namespace Pdik\ExactOnline\Entities\Activities;

use Carbon\CarbonImmutable;
use Pdik\ExactOnline\Entities\Entity;
use Pdik\ExactOnline\Entities\Workflow\RequestAttachment;

/**
 * /api/v1/{division}/activities/Tasks (GET, POST)
 *
 * @see https://start.exactonline.nl/docs/HlpRestAPIResourcesDetails.aspx?name=ActivitiesTasks
 *
 * @property string|null $ID The Primary key
 * @property string|null $Account The account that is related to the task
 * @property string|null $AccountName The name of the account
 * @property CarbonImmutable|null $ActionDate The end date by which the task has to be realized
 * @property list<RequestAttachment>|null $Attachments Attachments linked to the task
 * @property string|null $Contact The contact person that is related to the task
 * @property string|null $ContactFullName The name of the contact person
 * @property CarbonImmutable|null $Created Creation date
 * @property string|null $Creator User ID of the creator
 * @property string|null $CreatorFullName Name of the creator
 * @property string|null $CustomTaskType Custom type of the task. If both TaskType and CustomTaskType are specified then TaskType is preferred. This value is write-only.
 * @property string|null $Description The description of the task
 * @property int|null $Division The division of the task
 * @property string|null $Document The document that is linked to the task
 * @property string|null $DocumentSubject The subject of the document
 * @property string|null $Employee The employee that is linked to the task. Note : For POST/PUT: This field value is only used when the "Employees" featureset is enabled. For...
 * @property int|null $HID The human readable key
 * @property CarbonImmutable|null $Modified Last modified date
 * @property string|null $Modifier User ID of the last modifier
 * @property string|null $ModifierFullName Name of the last modifier
 * @property string|null $Notes The notes of the task
 * @property string|null $Opportunity The opportunity linked to the task
 * @property string|null $OpportunityName The name of the opportunity
 * @property string|null $Project The project linked to the task
 * @property string|null $ProjectDescription The description of the project
 * @property int|null $Status Status: 0 = Void, 5 = Rejected, 10 = Draft, 20 = Open, 30 = Approved, 40 = Realized, 50 = Processed
 * @property string|null $StatusDescription The description of the status
 * @property int|null $TaskType The type of the task. This value is write-only.0 = Other (default), 1 = Call, 2 = Request for information, 3 = Investigate, 4 = Corresponden...
 * @property string|null $TaskTypeDescription The description of the type of the task
 * @property string|null $User The user that has to realize the task
 * @property string|null $UserFullName The user name
 */
class Task extends Entity
{
    public const string PATH = 'activities/Tasks';

    public const array METHODS = ['GET', 'POST'];

    public const ?string SCOPE = 'organization-workflow';

    public const array TYPES = [
        'ID' => 'guid',
        'Account' => 'guid',
        'AccountName' => 'string',
        'ActionDate' => 'datetime',
        'Contact' => 'guid',
        'ContactFullName' => 'string',
        'Created' => 'datetime',
        'Creator' => 'guid',
        'CreatorFullName' => 'string',
        'CustomTaskType' => 'guid',
        'Description' => 'string',
        'Division' => 'int',
        'Document' => 'guid',
        'DocumentSubject' => 'string',
        'Employee' => 'guid',
        'HID' => 'int',
        'Modified' => 'datetime',
        'Modifier' => 'guid',
        'ModifierFullName' => 'string',
        'Notes' => 'string',
        'Opportunity' => 'guid',
        'OpportunityName' => 'string',
        'Project' => 'guid',
        'ProjectDescription' => 'string',
        'Status' => 'int',
        'StatusDescription' => 'string',
        'TaskType' => 'int',
        'TaskTypeDescription' => 'string',
        'User' => 'guid',
        'UserFullName' => 'string',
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
        'TaskTypeDescription',
    ];
}
