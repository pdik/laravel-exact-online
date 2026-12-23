<?php

declare(strict_types=1);

namespace Pdik\ExactOnline\Entities\Project;

use Carbon\CarbonImmutable;
use Pdik\ExactOnline\Entities\Entity;

/**
 * /api/v1/{division}/project/ProjectClassifications (GET, POST, PUT, DELETE)
 *
 * @see https://start.exactonline.nl/docs/HlpRestAPIResourcesDetails.aspx?name=ProjectProjectClassifications
 *
 * @property string|null $ID Primary key
 * @property string|null $Code Code
 * @property string|null $CostCenter Cost Center linked to the project classification
 * @property string|null $CostCenterDescription Description of Costcenter
 * @property string|null $CostUnit Cost unit linked to the project classification
 * @property string|null $CostUnitDescription Description of Costunit
 * @property CarbonImmutable|null $Created Creation date
 * @property string|null $Creator User ID of creator
 * @property string|null $CreatorFullName Name of creator
 * @property string|null $Description Description of the project classification
 * @property int|null $Division Division code
 * @property string|null $DivisionName Name of Division
 * @property CarbonImmutable|null $Modified Last modified date
 * @property string|null $Modifier User ID of modifier
 * @property string|null $ModifierFullName Name of modifier
 * @property bool|null $UseEmployeeCostCenter Indicates whether to use employee cost center and cost unit
 */
class ProjectClassification extends Entity
{
    public const string PATH = 'project/ProjectClassifications';

    public const array METHODS = ['GET', 'POST', 'PUT', 'DELETE'];

    public const ?string SCOPE = 'projects-projects';

    public const array TYPES = [
        'ID' => 'guid',
        'Code' => 'string',
        'CostCenter' => 'string',
        'CostCenterDescription' => 'string',
        'CostUnit' => 'string',
        'CostUnitDescription' => 'string',
        'Created' => 'datetime',
        'Creator' => 'guid',
        'CreatorFullName' => 'string',
        'Description' => 'string',
        'Division' => 'int',
        'DivisionName' => 'string',
        'Modified' => 'datetime',
        'Modifier' => 'guid',
        'ModifierFullName' => 'string',
        'UseEmployeeCostCenter' => 'bool',
    ];

    public const array REQUIRED = [
        'Code',
        'Description',
    ];

    public const array READ_ONLY = [
        'CostCenterDescription',
        'CostUnitDescription',
        'Created',
        'Creator',
        'CreatorFullName',
        'Division',
        'DivisionName',
        'Modified',
        'Modifier',
        'ModifierFullName',
    ];

    public const array CREATE_ONLY = [
        'ID',
    ];
}
