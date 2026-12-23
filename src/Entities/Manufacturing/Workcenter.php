<?php

declare(strict_types=1);

namespace Pdik\ExactOnline\Entities\Manufacturing;

use Carbon\CarbonImmutable;
use Pdik\ExactOnline\Entities\Entity;

/**
 * /api/v1/{division}/manufacturing/Workcenters (GET, POST, PUT, DELETE)
 *
 * @see https://start.exactonline.nl/docs/HlpRestAPIResourcesDetails.aspx?name=ManufacturingWorkcenters
 *
 * @property string|null $ID Primary key
 * @property int|null $Capacity Capacity of the work center
 * @property string|null $Code Code of the work center
 * @property string|null $Costcenter Reference to CostCenters
 * @property string|null $CostcenterDescription Description of Costcenter
 * @property string|null $Costunit Reference to CostUnits
 * @property string|null $CostunitDescription Description of Costunit
 * @property CarbonImmutable|null $Created Creation date
 * @property string|null $Creator User ID of creator
 * @property string|null $CreatorFullName Name of creator
 * @property string|null $Description Description of the work center
 * @property int|null $Division Division code
 * @property float|null $GeneralBurdenRate General burden rate
 * @property int|null $IsLaborBurdenPercent Indicates if labor burden is calculated as a percentage or amount
 * @property float|null $LaborBurdenRate Labor burden rate
 * @property float|null $MachineBurdenRate Machine burden rate
 * @property CarbonImmutable|null $Modified Last modified date
 * @property string|null $Modifier User ID of modifier
 * @property string|null $ModifierFullName Name of modifier
 * @property string|null $Notes Remarks
 * @property string|null $ProductionArea Area to which the work center belongs.
 * @property float|null $RunLaborRate Run labor rate
 * @property string|null $SearchCode Search code of the work center
 * @property float|null $SetupLaborRate Setup labor rate
 * @property int|null $Status Reference to WorkcenterStatus
 * @property int|null $Type Reference to WorkcenterTypes
 */
class Workcenter extends Entity
{
    public const string PATH = 'manufacturing/Workcenters';

    public const array METHODS = ['GET', 'POST', 'PUT', 'DELETE'];

    public const ?string SCOPE = 'manufacturing-shopfloor';

    public const array TYPES = [
        'ID' => 'guid',
        'Capacity' => 'int',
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
        'GeneralBurdenRate' => 'float',
        'IsLaborBurdenPercent' => 'int',
        'LaborBurdenRate' => 'float',
        'MachineBurdenRate' => 'float',
        'Modified' => 'datetime',
        'Modifier' => 'guid',
        'ModifierFullName' => 'string',
        'Notes' => 'string',
        'ProductionArea' => 'guid',
        'RunLaborRate' => 'float',
        'SearchCode' => 'string',
        'SetupLaborRate' => 'float',
        'Status' => 'int',
        'Type' => 'int',
    ];

    public const array REQUIRED = [
        'Code',
        'Description',
        'Status',
        'Type',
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
