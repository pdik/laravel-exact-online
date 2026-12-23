<?php

declare(strict_types=1);

namespace Pdik\ExactOnline\Entities\Project;

use Carbon\CarbonImmutable;
use Pdik\ExactOnline\Entities\Entity;

/**
 * /api/v1/{division}/project/ProjectPlanning (GET, POST, PUT, DELETE)
 *
 * @see https://start.exactonline.nl/docs/HlpRestAPIResourcesDetails.aspx?name=ProjectProjectPlanning
 *
 * @property string|null $ID Primary key
 * @property string|null $Account Account linked to the project planning
 * @property string|null $AccountCode Account code linked to project planning
 * @property string|null $AccountName Account name linked to project planning
 * @property int|null $BGTStatus Status of the background task for project planning, 1 = To be processed, 2 = Processed, 3 = Failed
 * @property int|null $CommunicationErrorStatus Status of the external calender linked to project planning, 0 = No error, 1 = Credentials error, 2 = Technical error, 3 = Both credentials &...
 * @property CarbonImmutable|null $Created Date and time the record was created
 * @property string|null $Creator The GUID ID of the user that created the project planning
 * @property string|null $CreatorFullName The full name of the user that created the project planning
 * @property string|null $CustomField Custom field endpoint. Provided only for the Exact Online Premium users.
 * @property string|null $Description The description of the project planning
 * @property int|null $Division The code of the company that the record is stored in
 * @property string|null $Employee The GUID ID of the employee that is linked to the project planning
 * @property string|null $EmployeeCode The code of the employee that is linked to the project planning
 * @property int|null $EmployeeHID The numeric ID of the employee that is linked to the project planning
 * @property CarbonImmutable|null $EndDate The end date of the project planning, this is to indicate when the planning ends. E.g: End of a project
 * @property float|null $Hours Hours planned for the employee
 * @property string|null $HourType The type of hours entered for the project planning, item with 'Time' type
 * @property string|null $HourTypeCode The code of the item with 'Time' type that is used in project planning, can be used for searching for hour type
 * @property string|null $HourTypeDescription The description of the item with 'Time' type that is used in project planning
 * @property bool|null $IsBrokenRecurrence Indicates whether the project planning is separated from the recurring planning
 * @property CarbonImmutable|null $Modified Date the project planning record was modified
 * @property string|null $Modifier The ID of the user that modified the project planning records
 * @property string|null $ModifierFullName The full name of the user that modified the project planning record
 * @property string|null $Notes Additional information on this project planning record
 * @property bool|null $OverAllocate Indicates whether the entries can have over allocated planning hours
 * @property string|null $Project Project ID that is linked to the planning
 * @property string|null $ProjectCode Project code that is linked to the planning
 * @property string|null $ProjectDescription Project description that is linked to the planning
 * @property string|null $ProjectPlanningRecurring Recurring planning linked to project planning
 * @property string|null $ProjectWBS Referenced project work break down structure ID that is linked to the project planning
 * @property string|null $ProjectWBSDescription Referenced project work break down structure description that is linked to the project planning
 * @property CarbonImmutable|null $StartDate Start date of the project planning
 * @property int|null $Status Status of the project planning, 1 = Reserved, 2 = Planned
 * @property int|null $Type Type of project planning, it will always be 4 for employee
 */
class ProjectPlanning extends Entity
{
    public const string PATH = 'project/ProjectPlanning';

    public const array METHODS = ['GET', 'POST', 'PUT', 'DELETE'];

    public const ?string SCOPE = 'projects-projects';

    public const bool WEBHOOK = true;

    public const array TYPES = [
        'ID' => 'guid',
        'Account' => 'guid',
        'AccountCode' => 'string',
        'AccountName' => 'string',
        'BGTStatus' => 'int',
        'CommunicationErrorStatus' => 'int',
        'Created' => 'datetime',
        'Creator' => 'guid',
        'CreatorFullName' => 'string',
        'CustomField' => 'string',
        'Description' => 'string',
        'Division' => 'int',
        'Employee' => 'guid',
        'EmployeeCode' => 'string',
        'EmployeeHID' => 'int',
        'EndDate' => 'datetime',
        'Hours' => 'float',
        'HourType' => 'guid',
        'HourTypeCode' => 'string',
        'HourTypeDescription' => 'string',
        'IsBrokenRecurrence' => 'bool',
        'Modified' => 'datetime',
        'Modifier' => 'guid',
        'ModifierFullName' => 'string',
        'Notes' => 'string',
        'OverAllocate' => 'bool',
        'Project' => 'guid',
        'ProjectCode' => 'string',
        'ProjectDescription' => 'string',
        'ProjectPlanningRecurring' => 'guid',
        'ProjectWBS' => 'guid',
        'ProjectWBSDescription' => 'string',
        'StartDate' => 'datetime',
        'Status' => 'int',
        'Type' => 'int',
    ];

    public const array REQUIRED = [
        'Description',
        'Employee',
        'EndDate',
        'HourType',
        'StartDate',
        'Status',
    ];

    public const array READ_ONLY = [
        'AccountCode',
        'AccountName',
        'BGTStatus',
        'CommunicationErrorStatus',
        'Created',
        'Creator',
        'CreatorFullName',
        'CustomField',
        'Division',
        'EmployeeCode',
        'EmployeeHID',
        'HourTypeCode',
        'HourTypeDescription',
        'IsBrokenRecurrence',
        'Modified',
        'Modifier',
        'ModifierFullName',
        'ProjectCode',
        'ProjectDescription',
        'ProjectPlanningRecurring',
        'ProjectWBSDescription',
        'Type',
    ];

    public const array CREATE_ONLY = [
        'ID',
    ];
}
