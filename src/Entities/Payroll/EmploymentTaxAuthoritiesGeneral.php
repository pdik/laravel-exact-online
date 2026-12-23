<?php

declare(strict_types=1);

namespace Pdik\ExactOnline\Entities\Payroll;

use Carbon\CarbonImmutable;
use Pdik\ExactOnline\Entities\Entity;

/**
 * /api/v1/{division}/payroll/EmploymentTaxAuthoritiesGeneral (GET)
 *
 * @see https://start.exactonline.nl/docs/HlpRestAPIResourcesDetails.aspx?name=PayrollEmploymentTaxAuthoritiesGeneral
 *
 * @property string|null $ID Primary key
 * @property string|null $Account ID of the account
 * @property CarbonImmutable|null $Created Creation date
 * @property string|null $Creator User ID of creator
 * @property string|null $CreatorFullName Name of creator
 * @property int|null $Division Division code
 * @property string|null $Employee Employee ID
 * @property string|null $EmployeeFullName Name of employee
 * @property int|null $EmployeeHID Employee number
 * @property string|null $Employment Employment
 * @property int|null $EmploymentHID Obsolete
 * @property int|null $EmploymentNumber Employment number
 * @property CarbonImmutable|null $EndDate End date of employment agencies
 * @property string|null $InfluenceInsuranceObligation Influence insurance obligation
 * @property string|null $InfluenceInsuranceObligationDescription Influence insurance obligation description
 * @property CarbonImmutable|null $Modified Last modified date
 * @property string|null $Modifier User ID of modifier
 * @property string|null $ModifierFullName Name of modifier
 * @property string|null $NatureOfWorkRelationship Nature of work relationship
 * @property string|null $NatureOfWorkRelationshipDescription Nature of work relationship description
 * @property string|null $PayrollTaxesNumber Payroll taxes number
 * @property CarbonImmutable|null $StartDate Start date of employment agencies
 * @property string|null $TypeOfIncome Type of income
 * @property string|null $TypeOfIncomeDescription Type of income description
 */
class EmploymentTaxAuthoritiesGeneral extends Entity
{
    public const string PATH = 'payroll/EmploymentTaxAuthoritiesGeneral';

    public const array METHODS = ['GET'];

    public const ?string SCOPE = 'hrm-payroll';

    public const array TYPES = [
        'ID' => 'guid',
        'Account' => 'guid',
        'Created' => 'datetime',
        'Creator' => 'guid',
        'CreatorFullName' => 'string',
        'Division' => 'int',
        'Employee' => 'guid',
        'EmployeeFullName' => 'string',
        'EmployeeHID' => 'int',
        'Employment' => 'guid',
        'EmploymentHID' => 'int',
        'EmploymentNumber' => 'int',
        'EndDate' => 'datetime',
        'InfluenceInsuranceObligation' => 'string',
        'InfluenceInsuranceObligationDescription' => 'string',
        'Modified' => 'datetime',
        'Modifier' => 'guid',
        'ModifierFullName' => 'string',
        'NatureOfWorkRelationship' => 'string',
        'NatureOfWorkRelationshipDescription' => 'string',
        'PayrollTaxesNumber' => 'string',
        'StartDate' => 'datetime',
        'TypeOfIncome' => 'string',
        'TypeOfIncomeDescription' => 'string',
    ];
}
