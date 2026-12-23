<?php

declare(strict_types=1);

namespace Pdik\ExactOnline\Entities\Financial;

use Carbon\CarbonImmutable;
use Pdik\ExactOnline\Entities\Entity;

/**
 * /api/v1/{division}/financial/Journals (GET, POST, PUT, DELETE)
 *
 * @see https://start.exactonline.nl/docs/HlpRestAPIResourcesDetails.aspx?name=FinancialJournals
 *
 * @property string|null $ID Primary Key
 * @property bool|null $AllowVariableCurrency Indicates if the journal allows variable currency
 * @property bool|null $AllowVariableExchangeRate Indicates if the journal allows the exchange rate of the currency of the amounts in the journal entry to be changed
 * @property bool|null $AllowVAT Indicates if the journal allows the use of VAT in the financial entry. Applicable only for General Journals
 * @property bool|null $AutoSave Indicates if the journal automatically saves the entries when the amount is in balance with the entry lines. Applicable for all types except...
 * @property string|null $Bank Reference to bank account. Only Bank journal type will have a value
 * @property string|null $BankAccountBICCode BIC code of the bank where the bank account is held. Only Bank journal type will have a value
 * @property string|null $BankAccountCountry Country of bank account. Only Bank journal type will have a value
 * @property string|null $BankAccountDescription Description of BankAccount. Only Bank journal type will have a value
 * @property string|null $BankAccountIBAN IBAN of the bank account. Only Bank journal type will have a value
 * @property string|null $BankAccountID Reference to the Bank Account linked to the Journal. Only Bank journal type will have a value
 * @property string|null $BankAccountIncludingMask Bank account number. Is mandatory for Journals that have Type = Bank
 * @property bool|null $BankAccountUseSEPA Obsolete. Whether or not use SEPA for the bank account
 * @property bool|null $BankAccountUseSepaDirectDebit Obsolete. Whether or not use SEPA direct debit for the bank account
 * @property string|null $BankName Name of bank account. Only Bank journal type will have a value
 * @property string|null $Code Primary key
 * @property CarbonImmutable|null $Created Creation date
 * @property string|null $Creator User ID of creator
 * @property string|null $CreatorFullName Name of creator
 * @property string|null $Currency Default Currency of the Journal. If AllowVariableCurrency is false this is the only currency that can be used
 * @property string|null $CurrencyDescription Description of Currency
 * @property string|null $CustomField Custom field endpoint
 * @property string|null $Description Name of the Journal
 * @property int|null $Division Division code
 * @property string|null $GLAccount Suspense general ledger account
 * @property string|null $GLAccountCode Code of GLAccount
 * @property string|null $GLAccountDescription Description of GLAccount
 * @property int|null $GLAccountType Type of GLAccount
 * @property bool|null $IsBlocked Indicates whether the journal is blocked or not.
 * @property CarbonImmutable|null $Modified Last modified date
 * @property string|null $Modifier User ID of modifier
 * @property string|null $ModifierFullName Name of modifier
 * @property string|null $PaymentInTransitAccount General ledger account for payment in transit
 * @property string|null $PaymentServiceAccountIdentifier Identifier detail of the Payment service account. Ex. EmailID for Paypal type of Payment service account
 * @property int|null $PaymentServiceProvider Type of Payment service provider. The following values are supported: 1 (Adyen), 2 (Paypal), 3 (Stripe). Is mandatory for Journals of Type 1...
 * @property string|null $PaymentServiceProviderName Name of the Payment service provider
 * @property int|null $Type Type of Journal. The following values are supported: 10 (Cash) 12 (Bank) 16 (Payment service) 20 (Sales) 21 (Return invoice) 22 (Purchase) 2...
 */
class Journal extends Entity
{
    public const string PATH = 'financial/Journals';

    public const array METHODS = ['GET', 'POST', 'PUT', 'DELETE'];

    public const ?string SCOPE = 'financial-generalledgers';

    public const array TYPES = [
        'ID' => 'guid',
        'AllowVariableCurrency' => 'bool',
        'AllowVariableExchangeRate' => 'bool',
        'AllowVAT' => 'bool',
        'AutoSave' => 'bool',
        'Bank' => 'guid',
        'BankAccountBICCode' => 'string',
        'BankAccountCountry' => 'string',
        'BankAccountDescription' => 'string',
        'BankAccountIBAN' => 'string',
        'BankAccountID' => 'guid',
        'BankAccountIncludingMask' => 'string',
        'BankAccountUseSEPA' => 'bool',
        'BankAccountUseSepaDirectDebit' => 'bool',
        'BankName' => 'string',
        'Code' => 'string',
        'Created' => 'datetime',
        'Creator' => 'guid',
        'CreatorFullName' => 'string',
        'Currency' => 'string',
        'CurrencyDescription' => 'string',
        'CustomField' => 'string',
        'Description' => 'string',
        'Division' => 'int',
        'GLAccount' => 'guid',
        'GLAccountCode' => 'string',
        'GLAccountDescription' => 'string',
        'GLAccountType' => 'int',
        'IsBlocked' => 'bool',
        'Modified' => 'datetime',
        'Modifier' => 'guid',
        'ModifierFullName' => 'string',
        'PaymentInTransitAccount' => 'guid',
        'PaymentServiceAccountIdentifier' => 'string',
        'PaymentServiceProvider' => 'int',
        'PaymentServiceProviderName' => 'string',
        'Type' => 'int',
    ];

    public const array READ_ONLY = [
        'BankAccountBICCode',
        'BankAccountCountry',
        'BankAccountDescription',
        'BankAccountIBAN',
        'BankAccountUseSEPA',
        'BankAccountUseSepaDirectDebit',
        'BankName',
        'Created',
        'Creator',
        'CreatorFullName',
        'CurrencyDescription',
        'CustomField',
        'Division',
        'GLAccountCode',
        'GLAccountDescription',
        'GLAccountType',
        'Modified',
        'Modifier',
        'ModifierFullName',
        'PaymentServiceProviderName',
    ];

    public const array CREATE_ONLY = [
        'ID',
    ];
}
