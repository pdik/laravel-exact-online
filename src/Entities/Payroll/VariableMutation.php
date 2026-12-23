<?php

declare(strict_types=1);

namespace Pdik\ExactOnline\Entities\Payroll;

use Pdik\ExactOnline\Entities\Entity;

/**
 * /api/v1/{division}/payroll/VariableMutations (GET, POST, PUT)
 *
 * @see https://start.exactonline.nl/docs/HlpRestAPIResourcesDetails.aspx?name=PayrollVariableMutations
 *
 * @property string|null $ID Primary key
 * @property string|null $Description Description for the payroll component entry
 * @property int|null $EmployeeHID Numeric number of Employee
 * @property string|null $EmployeeID Employee ID
 * @property int|null $EntryFieldType Entry field types: 1 = Quantity, 2 = Amount, 3 = Percentage
 * @property string|null $Notes Notes for the payroll component entry
 * @property string|null $PayrollComponent Payroll component code
 * @property string|null $PayrollComponentID Payroll component ID
 * @property int|null $PayrollPeriod Payroll period
 * @property int|null $PayrollYear Payroll year
 * @property int|null $Type Type of the entry: 1 = Days worked, 2 = Hours worked, 3 = Days ill, 4 = Hours ill, 5 = Days leave, 6 = Hours leave, 7 = Payroll component, 8...
 * @property float|null $Value Value of the entry
 */
class VariableMutation extends Entity
{
    public const string PATH = 'payroll/VariableMutations';

    public const array METHODS = ['GET', 'POST', 'PUT'];

    public const ?string SCOPE = 'hrm-payroll';

    public const array TYPES = [
        'ID' => 'guid',
        'Description' => 'string',
        'EmployeeHID' => 'int',
        'EmployeeID' => 'guid',
        'EntryFieldType' => 'int',
        'Notes' => 'string',
        'PayrollComponent' => 'string',
        'PayrollComponentID' => 'guid',
        'PayrollPeriod' => 'int',
        'PayrollYear' => 'int',
        'Type' => 'int',
        'Value' => 'float',
    ];

    public const array REQUIRED = [
        'EmployeeHID',
        'PayrollPeriod',
        'PayrollYear',
        'Type',
        'Value',
    ];

    public const array READ_ONLY = [
        'EmployeeID',
        'PayrollComponentID',
    ];

    public const array CREATE_ONLY = [
        'ID',
    ];
}
