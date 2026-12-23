<?php

declare(strict_types=1);

namespace Pdik\ExactOnline\Entities\Hrm;

use Carbon\CarbonImmutable;
use Pdik\ExactOnline\Entities\Entity;

/**
 * /api/v1/{division}/hrm/DivisionClassValues (GET)
 *
 * @see https://start.exactonline.nl/docs/HlpRestAPIResourcesDetails.aspx?name=HRMDivisionClassValues
 *
 * @property string|null $ID Primary key
 * @property list<DivisionClass>|null $Class_01 First classification
 * @property string|null $Class_01_ID First classification ID
 * @property list<DivisionClass>|null $Class_02 Second classification
 * @property string|null $Class_02_ID Second classification ID
 * @property list<DivisionClass>|null $Class_03 Third classification
 * @property string|null $Class_03_ID Third classification ID
 * @property list<DivisionClass>|null $Class_04 Fourth classification
 * @property string|null $Class_04_ID Fourth classification ID
 * @property list<DivisionClass>|null $Class_05 Fifth classification
 * @property string|null $Class_05_ID Fifth classification ID
 * @property CarbonImmutable|null $Created Creation date
 * @property string|null $Creator User ID of creator
 * @property string|null $CreatorFullName Name of creator
 * @property string|null $Customer ID of customer
 * @property int|null $Division Division code
 * @property CarbonImmutable|null $Modified Last modified date
 * @property string|null $Modifier User ID of modifier
 * @property string|null $ModifierFullName Name of modifier
 */
class DivisionClassValue extends Entity
{
    public const string PATH = 'hrm/DivisionClassValues';

    public const array METHODS = ['GET'];

    public const ?string SCOPE = 'organization-administration';

    public const array TYPES = [
        'ID' => 'guid',
        'Class_01_ID' => 'guid',
        'Class_02_ID' => 'guid',
        'Class_03_ID' => 'guid',
        'Class_04_ID' => 'guid',
        'Class_05_ID' => 'guid',
        'Created' => 'datetime',
        'Creator' => 'guid',
        'CreatorFullName' => 'string',
        'Customer' => 'guid',
        'Division' => 'int',
        'Modified' => 'datetime',
        'Modifier' => 'guid',
        'ModifierFullName' => 'string',
    ];

    public const array RELATIONS = [
        'Class_01' => DivisionClass::class,
        'Class_02' => DivisionClass::class,
        'Class_03' => DivisionClass::class,
        'Class_04' => DivisionClass::class,
        'Class_05' => DivisionClass::class,
    ];
}
