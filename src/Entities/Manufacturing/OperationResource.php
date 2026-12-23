<?php

declare(strict_types=1);

namespace Pdik\ExactOnline\Entities\Manufacturing;

use Carbon\CarbonImmutable;
use Pdik\ExactOnline\Entities\Entity;

/**
 * /api/v1/{division}/manufacturing/OperationResources (GET, POST, PUT, DELETE)
 *
 * @see https://start.exactonline.nl/docs/HlpRestAPIResourcesDetails.aspx?name=ManufacturingOperationResources
 *
 * @property string|null $ID Primary key
 * @property string|null $Account Reference to Accounts
 * @property float|null $AttendedPercentage Attended percentage
 * @property CarbonImmutable|null $Created Creation date
 * @property string|null $Creator User ID of creator
 * @property string|null $CreatorFullName Name of creator
 * @property string|null $Currency Reference to Currencies
 * @property int|null $Division Division code
 * @property float|null $EfficiencyPercentage Efficiency percentage
 * @property int|null $IsPrimary Indicates if this is the primary operation of the workcenter
 * @property CarbonImmutable|null $Modified Last modified date
 * @property string|null $Modifier User ID of modifier
 * @property string|null $ModifierFullName Name of modifier
 * @property string|null $Operation Reference to Operations
 * @property string|null $OperationDescription Description of Operation
 * @property int|null $PurchaseLeadDays Lead days from purchase
 * @property string|null $PurchaseUnit Unit of purchased item from supplier
 * @property string|null $PurchaseVATCode VAT code used for purchased item from supplier
 * @property float|null $Run Used in conjuction with RunMethod and EfficiencyPercentage to determine PlannedRunHours
 * @property int|null $RunMethod Reference to OperationRunMethods
 * @property float|null $Setup Used in conjunction with SetupCount and SetupUnit to determine PlannedSetupHours
 * @property string|null $SetupUnit Reference to TimeUnits
 * @property int|null $Type Reference to RoutingStepTypes
 * @property string|null $Workcenter Reference to Workcenter
 * @property string|null $WorkcenterDescription Description of Workcenter
 */
class OperationResource extends Entity
{
    public const string PATH = 'manufacturing/OperationResources';

    public const array METHODS = ['GET', 'POST', 'PUT', 'DELETE'];

    public const ?string SCOPE = 'manufacturing-production';

    public const array TYPES = [
        'ID' => 'guid',
        'Account' => 'guid',
        'AttendedPercentage' => 'float',
        'Created' => 'datetime',
        'Creator' => 'guid',
        'CreatorFullName' => 'string',
        'Currency' => 'string',
        'Division' => 'int',
        'EfficiencyPercentage' => 'float',
        'IsPrimary' => 'int',
        'Modified' => 'datetime',
        'Modifier' => 'guid',
        'ModifierFullName' => 'string',
        'Operation' => 'guid',
        'OperationDescription' => 'string',
        'PurchaseLeadDays' => 'int',
        'PurchaseUnit' => 'string',
        'PurchaseVATCode' => 'string',
        'Run' => 'float',
        'RunMethod' => 'int',
        'Setup' => 'float',
        'SetupUnit' => 'string',
        'Type' => 'int',
        'Workcenter' => 'guid',
        'WorkcenterDescription' => 'string',
    ];

    public const array REQUIRED = [
        'Operation',
    ];

    public const array READ_ONLY = [
        'Created',
        'Creator',
        'CreatorFullName',
        'Division',
        'Modified',
        'Modifier',
        'ModifierFullName',
        'OperationDescription',
        'WorkcenterDescription',
    ];

    public const array CREATE_ONLY = [
        'ID',
    ];
}
