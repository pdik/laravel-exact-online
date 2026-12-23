<?php

declare(strict_types=1);

namespace Pdik\ExactOnline\Entities\Read;

use Carbon\CarbonImmutable;
use Pdik\ExactOnline\Entities\Entity;

/**
 * /api/v1/{division}/read/project/RecentHoursByNumberOfWeeksByDate (GET)
 *
 * @see https://start.exactonline.nl/docs/HlpRestAPIResourcesDetails.aspx?name=ReadProjectRecentHoursByNumberOfWeeksByDate
 *
 * @property int|null $Id Primary key
 * @property string|null $AccountCode Code of account linked to the project that hours are being entered to
 * @property string|null $AccountId ID of account linked to the project that hours are being entered to
 * @property string|null $AccountName Name of account linked to the project that hours are being entered to
 * @property string|null $Activity The activity of the project that the hours are entered to
 * @property string|null $ActivityDescription Name of activity of the project that the hours are entered to
 * @property CarbonImmutable|null $Date Date of hour entry record by week
 * @property string|null $EntryId Entry ID of record
 * @property float|null $HoursApproved Hours approved
 * @property float|null $HoursApprovedBillable Billable hours that is approved
 * @property float|null $HoursDraft Hours saved as draft
 * @property float|null $HoursDraftBillable Billable hours saved as draft
 * @property float|null $HoursRejected Hours that are rejected
 * @property float|null $HoursRejectedBillable Billable hours that are rejected
 * @property float|null $HoursSubmitted Hours that are submitted
 * @property float|null $HoursSubmittedBillable Billable hours that are submitted
 * @property string|null $ItemCode Code of the item that is used for hours
 * @property string|null $ItemDescription Description of the item that is used for hours
 * @property string|null $ItemId ID of the item that is used for hours
 * @property string|null $Notes Notes entered regarding the information of the hours entered
 * @property string|null $ProjectCode Code of project that the hours are entered on
 * @property string|null $ProjectDescription Description of project that the hours are entered on
 * @property string|null $ProjectId ID of project that the hours are entered on
 * @property int|null $WeekNumber The week number that the hours are entered on
 */
class ProjectRecentHoursByNumberOfWeeksByDate extends Entity
{
    public const string PATH = 'read/project/RecentHoursByNumberOfWeeksByDate';

    public const array METHODS = ['GET'];

    public const array KEY = ['Id'];

    public const ?string SCOPE = 'projects-billing';

    public const array TYPES = [
        'Id' => 'int',
        'AccountCode' => 'string',
        'AccountId' => 'guid',
        'AccountName' => 'string',
        'Activity' => 'guid',
        'ActivityDescription' => 'string',
        'Date' => 'datetime',
        'EntryId' => 'guid',
        'HoursApproved' => 'float',
        'HoursApprovedBillable' => 'float',
        'HoursDraft' => 'float',
        'HoursDraftBillable' => 'float',
        'HoursRejected' => 'float',
        'HoursRejectedBillable' => 'float',
        'HoursSubmitted' => 'float',
        'HoursSubmittedBillable' => 'float',
        'ItemCode' => 'string',
        'ItemDescription' => 'string',
        'ItemId' => 'guid',
        'Notes' => 'string',
        'ProjectCode' => 'string',
        'ProjectDescription' => 'string',
        'ProjectId' => 'guid',
        'WeekNumber' => 'int',
    ];
}
