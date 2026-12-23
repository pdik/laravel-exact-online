<?php

declare(strict_types=1);

namespace Pdik\ExactOnline\Entities\FinancialTransaction;

use Carbon\CarbonImmutable;
use Pdik\ExactOnline\Entities\Entity;

/**
 * /api/v1/{division}/financialtransaction/BankEntries (GET, POST, DELETE)
 *
 * @see https://start.exactonline.nl/docs/HlpRestAPIResourcesDetails.aspx?name=FinancialTransactionBankEntries
 *
 * @property string|null $EntryID Primary key
 * @property list<BankEntryLine>|null $BankEntryLines Collection of lines
 * @property string|null $BankStatementDocument Reference to document with bank statement
 * @property int|null $BankStatementDocumentNumber Document number of document with bank statement
 * @property string|null $BankStatementDocumentSubject Subject of document with bank statement
 * @property float|null $ClosingBalanceFC Closing balance in the currency of the transaction
 * @property CarbonImmutable|null $Created Creation date
 * @property string|null $Currency Currency code
 * @property string|null $CustomField Custom field endpoint
 * @property int|null $Division Division code
 * @property int|null $EntryNumber Entry number
 * @property int|null $FinancialPeriod The period of the transaction lines. The period should exist in the period date table
 * @property int|null $FinancialYear The financial year to which the entry belongs. The financial year should exist in the period date table
 * @property string|null $JournalCode Code of Journal
 * @property string|null $JournalDescription Description of Journal
 * @property CarbonImmutable|null $Modified Last modified date
 * @property float|null $OpeningBalanceFC Opening balance in the currency of the transaction
 * @property int|null $Status Status: 20 = Open, 50 = Processed
 * @property string|null $StatusDescription Description of Status
 */
class BankEntry extends Entity
{
    public const string PATH = 'financialtransaction/BankEntries';

    public const array METHODS = ['GET', 'POST', 'DELETE'];

    public const array KEY = ['EntryID'];

    public const ?string SCOPE = 'financial-accounting';

    public const bool WEBHOOK = true;

    public const array TYPES = [
        'EntryID' => 'guid',
        'BankStatementDocument' => 'guid',
        'BankStatementDocumentNumber' => 'int',
        'BankStatementDocumentSubject' => 'string',
        'ClosingBalanceFC' => 'float',
        'Created' => 'datetime',
        'Currency' => 'string',
        'CustomField' => 'string',
        'Division' => 'int',
        'EntryNumber' => 'int',
        'FinancialPeriod' => 'int',
        'FinancialYear' => 'int',
        'JournalCode' => 'string',
        'JournalDescription' => 'string',
        'Modified' => 'datetime',
        'OpeningBalanceFC' => 'float',
        'Status' => 'int',
        'StatusDescription' => 'string',
    ];

    public const array RELATIONS = [
        'BankEntryLines' => BankEntryLine::class,
    ];

    public const array REQUIRED = [
        'BankEntryLines',
        'JournalCode',
    ];

    public const array READ_ONLY = [
        'BankStatementDocumentNumber',
        'BankStatementDocumentSubject',
        'Created',
        'CustomField',
        'Division',
        'JournalDescription',
        'Modified',
        'Status',
        'StatusDescription',
    ];
}
