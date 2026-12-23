<?php

declare(strict_types=1);

namespace Pdik\ExactOnline\Entities\Read;

use Pdik\ExactOnline\Entities\Entity;

/**
 * /api/v1/{division}/read/project/TimeAndBillingActivitiesAndExpenses (GET)
 *
 * @see https://start.exactonline.nl/docs/HlpRestAPIResourcesDetails.aspx?name=ReadProjectTimeAndBillingActivitiesAndExpenses
 *
 * @property string|null $ID ID of activity or expense
 * @property string|null $DefaultItem ID of the defaultItem
 * @property string|null $DefaultItemCode Item code of the defaultItem
 * @property string|null $DefaultItemDescription Description of the defaultItem
 * @property string|null $Description Description of activity or expense
 * @property string|null $ParentDescription Description of its parent
 */
class ProjectTimeAndBillingActivitiesAndExpense extends Entity
{
    public const string PATH = 'read/project/TimeAndBillingActivitiesAndExpenses';

    public const array METHODS = ['GET'];

    public const ?string SCOPE = 'projects-billing';

    public const array TYPES = [
        'ID' => 'guid',
        'DefaultItem' => 'guid',
        'DefaultItemCode' => 'string',
        'DefaultItemDescription' => 'string',
        'Description' => 'string',
        'ParentDescription' => 'string',
    ];
}
