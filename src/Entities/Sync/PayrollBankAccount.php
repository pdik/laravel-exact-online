<?php

declare(strict_types=1);

namespace Pdik\ExactOnline\Entities\Sync;

use Carbon\CarbonImmutable;
use Pdik\ExactOnline\Entities\Entity;

/**
 * /api/v1/{division}/sync/Payroll/BankAccounts (GET)
 *
 * @see https://start.exactonline.nl/docs/HlpRestAPIResourcesDetails.aspx?name=SyncPayrollBankAccounts
 *
 * @property int|null $Timestamp Timestamp
 * @property string|null $BankAccountHolderName The bank account holder name. (maximum of 50 characters)
 * @property string|null $BICCode BIC code of the bank where the bank account is held. (maximum of 11 characters)
 * @property CarbonImmutable|null $Created Creation date
 * @property string|null $Creator User ID of creator
 * @property string|null $CreatorFullName Name of creator
 * @property string|null $Description The description of the bank account. (maximum of 60 characters)
 * @property string|null $Employee This is the employee id to which the bank account belongs to.
 * @property string|null $EmployeeFullName Name of employee
 * @property int|null $EmployeeHID Numeric number of Employee
 * @property string|null $ID Primary key
 * @property bool|null $Main This indicates if the bank account is the main bank account
 * @property CarbonImmutable|null $Modified Last modified date
 * @property string|null $Modifier User ID of modifier
 * @property string|null $ModifierFullName Name of modifier
 * @property string|null $Number This is the bank account number. (maximum of 34 characters)
 */
class PayrollBankAccount extends Entity
{
    public const string PATH = 'sync/Payroll/BankAccounts';

    public const array METHODS = ['GET'];

    public const array KEY = ['Timestamp'];

    public const ?string SCOPE = 'hrm-payroll';

    public const array TYPES = [
        'Timestamp' => 'int64',
        'BankAccountHolderName' => 'string',
        'BICCode' => 'string',
        'Created' => 'datetime',
        'Creator' => 'guid',
        'CreatorFullName' => 'string',
        'Description' => 'string',
        'Employee' => 'guid',
        'EmployeeFullName' => 'string',
        'EmployeeHID' => 'int',
        'ID' => 'guid',
        'Main' => 'bool',
        'Modified' => 'datetime',
        'Modifier' => 'guid',
        'ModifierFullName' => 'string',
        'Number' => 'string',
    ];
}
