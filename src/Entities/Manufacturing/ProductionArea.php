<?php

declare(strict_types=1);

namespace Pdik\ExactOnline\Entities\Manufacturing;

use Carbon\CarbonImmutable;
use Pdik\ExactOnline\Entities\Entity;

/**
 * /api/v1/{division}/manufacturing/ProductionAreas (GET, POST, PUT, DELETE)
 *
 * @see https://start.exactonline.nl/docs/HlpRestAPIResourcesDetails.aspx?name=ManufacturingProductionAreas
 *
 * @property string|null $ID Primary key
 * @property string|null $Code Code of the production area group
 * @property string|null $Costcenter Reference to Cost center
 * @property string|null $CostcenterDescription Description of Costcenter
 * @property string|null $Costunit Reference to Cost unit
 * @property string|null $CostunitDescription Description of Costunit
 * @property CarbonImmutable|null $Created Creation date
 * @property string|null $Creator User ID of creator
 * @property string|null $CreatorFullName Name of creator
 * @property string|null $Description Description of the production area
 * @property int|null $Division Division code
 * @property int|null $IsDefault Indicates if this is the default production area. This will be used when creating a new production area
 * @property CarbonImmutable|null $Modified Last modified date
 * @property string|null $Modifier User ID of modifier
 * @property string|null $ModifierFullName Name of modifier
 * @property string|null $Notes Production area notes
 */
class ProductionArea extends Entity
{
    public const string PATH = 'manufacturing/ProductionAreas';

    public const array METHODS = ['GET', 'POST', 'PUT', 'DELETE'];

    public const ?string SCOPE = 'manufacturing-production';

    public const array TYPES = [
        'ID' => 'guid',
        'Code' => 'string',
        'Costcenter' => 'string',
        'CostcenterDescription' => 'string',
        'Costunit' => 'string',
        'CostunitDescription' => 'string',
        'Created' => 'datetime',
        'Creator' => 'guid',
        'CreatorFullName' => 'string',
        'Description' => 'string',
        'Division' => 'int',
        'IsDefault' => 'int',
        'Modified' => 'datetime',
        'Modifier' => 'guid',
        'ModifierFullName' => 'string',
        'Notes' => 'string',
    ];

    public const array REQUIRED = [
        'Code',
        'Description',
    ];

    public const array READ_ONLY = [
        'CostcenterDescription',
        'CostunitDescription',
        'Created',
        'Creator',
        'CreatorFullName',
        'Division',
        'Modified',
        'Modifier',
        'ModifierFullName',
    ];

    public const array CREATE_ONLY = [
        'ID',
    ];
}
