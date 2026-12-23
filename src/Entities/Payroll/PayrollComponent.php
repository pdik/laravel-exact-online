<?php

declare(strict_types=1);

namespace Pdik\ExactOnline\Entities\Payroll;

use Carbon\CarbonImmutable;
use Pdik\ExactOnline\Entities\Entity;

/**
 * /api/v1/beta/{division}/payroll/PayrollComponents (GET) [beta]
 *
 * @see https://start.exactonline.nl/docs/HlpRestAPIResourcesDetails.aspx?name=PayrollPayrollComponents
 *
 * @property string|null $ID ID
 * @property int|null $Calculate Calculate
 * @property string|null $Category Category
 * @property string|null $CategoryDescription Category description
 * @property string|null $Code Code
 * @property CarbonImmutable|null $Created Created
 * @property string|null $Creator Creator
 * @property string|null $CreatorFullName Creator full name
 * @property string|null $Description Description
 * @property int|null $Division Division
 * @property string|null $EmploymentConditionGroupCode Employment condition group code
 * @property string|null $EmploymentConditionGroupDescription Employment condition group description
 * @property CarbonImmutable|null $EndDate End date
 * @property string|null $GLClassification GL classification
 * @property string|null $GLClassificationDescription GL classification description
 * @property CarbonImmutable|null $Modified Modified
 * @property string|null $Modifier Modifier
 * @property string|null $ModifierFullName Modifier full name
 * @property string|null $PensionDeclarationClassification Pension declaration classification
 * @property string|null $PensionDeclarationClassificationDescription Pension declaration classification description
 * @property string|null $PensionDeclarationSubclassification Pension declaration subclassification
 * @property string|null $PensionDeclarationSubclassificationDescription Pension declaration subclassification description
 * @property string|null $SearchCode Search code
 * @property CarbonImmutable|null $StartDate Start date
 * @property string|null $Subcategory Subcategory
 * @property string|null $SubcategoryDescription Subcategory description
 * @property string|null $TaxDeclarationClassification Tax declaration classification
 * @property string|null $TaxDeclarationClassificationDescription Tax declaration classification description
 * @property int|null $TransactionType Transaction type: 1 - Normal, 2- Special, 3 - Normal and special
 * @property int|null $Type Type: 1 - Allowance, 2- Deduction, 3 - Subtotal
 * @property string|null $WageListClassification Wage list classification
 * @property string|null $WageListClassificationDescription Wage list classification description
 */
class PayrollComponent extends Entity
{
    public const string PATH = 'payroll/PayrollComponents';

    public const array METHODS = ['GET'];

    public const ?string SCOPE = 'hrm-payroll';

    public const bool BETA = true;

    public const string PREFIX = 'beta/{division}/';

    public const array TYPES = [
        'ID' => 'guid',
        'Calculate' => 'int',
        'Category' => 'string',
        'CategoryDescription' => 'string',
        'Code' => 'string',
        'Created' => 'datetime',
        'Creator' => 'guid',
        'CreatorFullName' => 'string',
        'Description' => 'string',
        'Division' => 'int',
        'EmploymentConditionGroupCode' => 'string',
        'EmploymentConditionGroupDescription' => 'string',
        'EndDate' => 'datetime',
        'GLClassification' => 'string',
        'GLClassificationDescription' => 'string',
        'Modified' => 'datetime',
        'Modifier' => 'guid',
        'ModifierFullName' => 'string',
        'PensionDeclarationClassification' => 'string',
        'PensionDeclarationClassificationDescription' => 'string',
        'PensionDeclarationSubclassification' => 'string',
        'PensionDeclarationSubclassificationDescription' => 'string',
        'SearchCode' => 'string',
        'StartDate' => 'datetime',
        'Subcategory' => 'string',
        'SubcategoryDescription' => 'string',
        'TaxDeclarationClassification' => 'string',
        'TaxDeclarationClassificationDescription' => 'string',
        'TransactionType' => 'int',
        'Type' => 'int',
        'WageListClassification' => 'string',
        'WageListClassificationDescription' => 'string',
    ];
}
