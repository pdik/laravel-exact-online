<?php

declare(strict_types=1);

namespace Pdik\ExactOnline\Entities\Manufacturing;

use Carbon\CarbonImmutable;
use Pdik\ExactOnline\Entities\Entity;

/**
 * /api/v1/{division}/manufacturing/TimeTransactions (GET, POST, PUT, DELETE)
 *
 * @see https://start.exactonline.nl/docs/HlpRestAPIResourcesDetails.aspx?name=ManufacturingTimeTransactions
 *
 * @property string|null $ID Primary key
 * @property int|null $Activity Manufacturing time type: Setup = 10, Run = 20
 * @property CarbonImmutable|null $Created Creation date
 * @property string|null $Creator User ID of creator
 * @property string|null $CreatorFullName Name of creator
 * @property CarbonImmutable|null $Date Date
 * @property int|null $Division Division code
 * @property string|null $Employee Employee linked to the transaction
 * @property float|null $Hours Machine hours
 * @property int|null $IsOperationFinished Is the operation finished?
 * @property float|null $LaborHours Labor Hours on the operation
 * @property CarbonImmutable|null $Modified Last modified date
 * @property string|null $Modifier User ID of modifier
 * @property string|null $ModifierFullName Name of modifier
 * @property string|null $Notes Notes linked to the time transaction
 * @property float|null $PercentComplete Percentage of the operation that is complete
 * @property float|null $Quantity Quantity
 * @property string|null $RoutingStepPlan Routing step linked to the transaction
 * @property string|null $ShopOrder Shop order linked to the transaction
 * @property int|null $Status Status of the transaction: Draft = 1, Rejected = 2, Submitted = 10, Final = 20
 * @property string|null $TimedTimeTransaction Timed time transaction linked to the transaction
 * @property string|null $WorkCenter Workcenter linked to the transaction
 */
class TimeTransaction extends Entity
{
    public const string PATH = 'manufacturing/TimeTransactions';

    public const array METHODS = ['GET', 'POST', 'PUT', 'DELETE'];

    public const ?string SCOPE = 'manufacturing-shopfloor';

    public const array TYPES = [
        'ID' => 'guid',
        'Activity' => 'int',
        'Created' => 'datetime',
        'Creator' => 'guid',
        'CreatorFullName' => 'string',
        'Date' => 'datetime',
        'Division' => 'int',
        'Employee' => 'guid',
        'Hours' => 'float',
        'IsOperationFinished' => 'int',
        'LaborHours' => 'float',
        'Modified' => 'datetime',
        'Modifier' => 'guid',
        'ModifierFullName' => 'string',
        'Notes' => 'string',
        'PercentComplete' => 'float',
        'Quantity' => 'float',
        'RoutingStepPlan' => 'guid',
        'ShopOrder' => 'guid',
        'Status' => 'int',
        'TimedTimeTransaction' => 'guid',
        'WorkCenter' => 'guid',
    ];

    public const array REQUIRED = [
        'Employee',
        'Hours',
    ];

    public const array READ_ONLY = [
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
