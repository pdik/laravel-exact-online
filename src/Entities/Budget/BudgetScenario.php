<?php

declare(strict_types=1);

namespace Pdik\ExactOnline\Entities\Budget;

use Carbon\CarbonImmutable;
use Pdik\ExactOnline\Entities\Entity;

/**
 * /api/v1/beta/{division}/budget/BudgetScenarios (GET) [beta]
 *
 * @see https://start.exactonline.nl/docs/HlpRestAPIResourcesDetails.aspx?name=BudgetBudgetScenarios
 *
 * @property string|null $ID Primary key
 * @property string|null $Code Budget scenario code
 * @property CarbonImmutable|null $Created Creation date
 * @property string|null $Creator User ID of creator
 * @property string|null $CreatorFullName Name of creator
 * @property string|null $Description Budget scenario description
 * @property int|null $Division Division code
 * @property int|null $FromYear From year
 * @property CarbonImmutable|null $Modified Last modified date
 * @property string|null $Modifier User ID of modifier
 * @property string|null $ModifierFullName Name of modifier
 * @property int|null $ToYear To year
 */
class BudgetScenario extends Entity
{
    public const string PATH = 'budget/BudgetScenarios';

    public const array METHODS = ['GET'];

    public const ?string SCOPE = 'financial-budgets';

    public const bool BETA = true;

    public const string PREFIX = 'beta/{division}/';

    public const array TYPES = [
        'ID' => 'guid',
        'Code' => 'string',
        'Created' => 'datetime',
        'Creator' => 'guid',
        'CreatorFullName' => 'string',
        'Description' => 'string',
        'Division' => 'int',
        'FromYear' => 'int',
        'Modified' => 'datetime',
        'Modifier' => 'guid',
        'ModifierFullName' => 'string',
        'ToYear' => 'int',
    ];
}
