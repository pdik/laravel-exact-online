<?php

declare(strict_types=1);

namespace Pdik\ExactOnline\Entities\Read;

use Pdik\ExactOnline\Entities\Entity;

/**
 * /api/v1/{division}/read/project/TimeAndBillingProjectDetailsByID (GET)
 *
 * @see https://start.exactonline.nl/docs/HlpRestAPIResourcesDetails.aspx?name=ReadProjectTimeAndBillingProjectDetailsByID
 *
 * @property string|null $ID Primary key
 * @property string|null $Account The ID of the account that the project is linked to
 * @property string|null $AccountName The name of the account that the project is linked to
 * @property string|null $Code The code of the account that the project is linked to
 * @property string|null $Description The description of the account that project is linked to
 * @property int|null $Type The project type. E.g: 1 = Campaign, 2 = Fixed Price, 3 = Time and Material, 4 = Non Billable, 5 = Prepaid
 */
class ProjectTimeAndBillingProjectDetailsByID extends Entity
{
    public const string PATH = 'read/project/TimeAndBillingProjectDetailsByID';

    public const array METHODS = ['GET'];

    public const ?string SCOPE = 'projects-billing';

    public const array TYPES = [
        'ID' => 'guid',
        'Account' => 'guid',
        'AccountName' => 'string',
        'Code' => 'string',
        'Description' => 'string',
        'Type' => 'int',
    ];
}
