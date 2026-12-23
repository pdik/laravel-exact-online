<?php

declare(strict_types=1);

namespace Pdik\ExactOnline\Entities\Accountancy;

use Carbon\CarbonImmutable;
use Pdik\ExactOnline\Entities\Entity;

/**
 * /api/v1/{division}/accountancy/SolutionLinks (GET, POST, PUT, DELETE)
 *
 * @see https://start.exactonline.nl/docs/HlpRestAPIResourcesDetails.aspx?name=AccountancySolutionLinks
 *
 * @property string|null $ID Primary key
 * @property string|null $Account ID of account to which solution is linked
 * @property CarbonImmutable|null $Created Creation date
 * @property string|null $Creator User ID of creator
 * @property int|null $Division Accountant main division
 * @property int|null $ExternalSolutionCode If type is external predefined, represents ID of PracticeManagementExternalSolutions (mandatory for External solution)
 * @property string|null $ExternalSolutionName Name of the external solution
 * @property string|null $ExternalSolutionUrl Customer URl in external solution, like solution.com/id123 (mandatory for External and ExternalOther solution)
 * @property int|null $InternalSolutionDivision Division code of linked internal solution (mandatory for Internal solution)
 * @property CarbonImmutable|null $Modified Last modified date
 * @property string|null $Modifier User ID of modifier
 * @property string|null $Name Name of the solution link
 * @property string|null $OtherExternalSolutionName Name of the custom external solution (mandatory for ExternalOther solution)
 * @property int|null $SolutionType Type of solution: 0 - Internal(EOL), 1 - External(Wellknown solution), 2 - ExternalOther
 * @property int|null $Status Link status: 0 - Active, 1 - Inactive, 2 -Archived
 */
class SolutionLink extends Entity
{
    public const string PATH = 'accountancy/SolutionLinks';

    public const array METHODS = ['GET', 'POST', 'PUT', 'DELETE'];

    public const ?string SCOPE = 'accountancy-practicemanagement';

    public const array TYPES = [
        'ID' => 'guid',
        'Account' => 'guid',
        'Created' => 'datetime',
        'Creator' => 'guid',
        'Division' => 'int',
        'ExternalSolutionCode' => 'int',
        'ExternalSolutionName' => 'string',
        'ExternalSolutionUrl' => 'string',
        'InternalSolutionDivision' => 'int',
        'Modified' => 'datetime',
        'Modifier' => 'guid',
        'Name' => 'string',
        'OtherExternalSolutionName' => 'string',
        'SolutionType' => 'int',
        'Status' => 'int',
    ];

    public const array REQUIRED = [
        'Account',
        'SolutionType',
    ];

    public const array READ_ONLY = [
        'ID',
        'Created',
        'Creator',
        'Division',
        'ExternalSolutionName',
        'Modified',
        'Modifier',
        'Status',
    ];
}
