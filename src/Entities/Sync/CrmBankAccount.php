<?php

declare(strict_types=1);

namespace Pdik\ExactOnline\Entities\Sync;

use Carbon\CarbonImmutable;
use Pdik\ExactOnline\Entities\Entity;

/**
 * /api/v1/{division}/sync/CRM/BankAccounts (GET)
 *
 * @see https://start.exactonline.nl/docs/HlpRestAPIResourcesDetails.aspx?name=SyncCRMBankAccounts
 *
 * @property int|null $Timestamp Timestamp
 * @property string|null $Account Account (customer, supplier) to which the bank account belongs
 * @property string|null $AccountName The name of the account
 * @property string|null $Bank Obsolete
 * @property string|null $BankAccount The bank account number
 * @property string|null $BankAccountHolderName Name of the holder of the bank account, as known by the bank
 * @property string|null $BankDescription Obsolete
 * @property string|null $BankName Obsolete
 * @property string|null $BICCode BIC code of the bank where the bank account is held
 * @property bool|null $Blocked Indicates if the bank account is blocked
 * @property CarbonImmutable|null $Created Creation date
 * @property string|null $Creator User ID of creator
 * @property string|null $CreatorFullName Name of creator
 * @property string|null $Description Description of the bank account
 * @property int|null $Division Division code
 * @property string|null $Format Format that belongs to the bank account number
 * @property string|null $IBAN Obsolete
 * @property string|null $ID Primary key
 * @property bool|null $Main Indicates if the bank account is the main bank account
 * @property CarbonImmutable|null $Modified Last modified date
 * @property string|null $Modifier User ID of modifier
 * @property string|null $ModifierFullName Name of modifier
 * @property string|null $PaymentServiceAccount ID of the Payment service account. Used when Type is 'P' (Payment service)
 * @property string|null $Type The type indicates what entity the bank account is used for. A = Account (default), E = Employee, K = Cash, P = Payment service, R = Bank, S...
 * @property string|null $TypeDescription Description of the Type
 */
class CrmBankAccount extends Entity
{
    public const string PATH = 'sync/CRM/BankAccounts';

    public const array METHODS = ['GET'];

    public const array KEY = ['Timestamp'];

    public const ?string SCOPE = 'crm-accounts';

    public const array TYPES = [
        'Timestamp' => 'int64',
        'Account' => 'guid',
        'AccountName' => 'string',
        'Bank' => 'guid',
        'BankAccount' => 'string',
        'BankAccountHolderName' => 'string',
        'BankDescription' => 'string',
        'BankName' => 'string',
        'BICCode' => 'string',
        'Blocked' => 'bool',
        'Created' => 'datetime',
        'Creator' => 'guid',
        'CreatorFullName' => 'string',
        'Description' => 'string',
        'Division' => 'int',
        'Format' => 'string',
        'IBAN' => 'string',
        'ID' => 'guid',
        'Main' => 'bool',
        'Modified' => 'datetime',
        'Modifier' => 'guid',
        'ModifierFullName' => 'string',
        'PaymentServiceAccount' => 'guid',
        'Type' => 'string',
        'TypeDescription' => 'string',
    ];
}
