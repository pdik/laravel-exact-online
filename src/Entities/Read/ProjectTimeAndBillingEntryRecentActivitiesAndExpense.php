<?php

declare(strict_types=1);

namespace Pdik\ExactOnline\Entities\Read;

use Carbon\CarbonImmutable;
use Pdik\ExactOnline\Entities\Entity;

/**
 * /api/v1/{division}/read/project/TimeAndBillingEntryRecentActivitiesAndExpenses (GET)
 *
 * @see https://start.exactonline.nl/docs/HlpRestAPIResourcesDetails.aspx?name=ReadProjectTimeAndBillingEntryRecentActivitiesAndExpenses
 *
 * @property string|null $ID Primary key
 * @property CarbonImmutable|null $DateLastUsed Date last used
 * @property string|null $DefaultItem ID of the defaultItem
 * @property string|null $DefaultItemCode Item code of the defaultItem
 * @property string|null $DefaultItemDescription Description of the defaultItem
 * @property string|null $Description Description
 * @property string|null $ParentDescription Description of Parent
 */
class ProjectTimeAndBillingEntryRecentActivitiesAndExpense extends Entity
{
    public const string PATH = 'read/project/TimeAndBillingEntryRecentActivitiesAndExpenses';

    public const array METHODS = ['GET'];

    public const ?string SCOPE = 'projects-billing';

    public const array TYPES = [
        'ID' => 'guid',
        'DateLastUsed' => 'datetime',
        'DefaultItem' => 'guid',
        'DefaultItemCode' => 'string',
        'DefaultItemDescription' => 'string',
        'Description' => 'string',
        'ParentDescription' => 'string',
    ];
}
