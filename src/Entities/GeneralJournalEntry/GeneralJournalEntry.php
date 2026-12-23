<?php

declare(strict_types=1);

namespace Pdik\ExactOnline\Entities\GeneralJournalEntry;

use Carbon\CarbonImmutable;
use Pdik\ExactOnline\Entities\Entity;

/**
 * /api/v1/{division}/generaljournalentry/GeneralJournalEntries (GET, POST, DELETE)
 *
 * @see https://start.exactonline.nl/docs/HlpRestAPIResourcesDetails.aspx?name=GeneralJournalEntryGeneralJournalEntries
 *
 * @property string|null $EntryID Primary key
 * @property CarbonImmutable|null $Created Creation date
 * @property string|null $Currency Currency code
 * @property string|null $CustomField Custom field endpoint
 * @property int|null $Division Division code
 * @property int|null $EntryNumber Entry number
 * @property float|null $ExchangeRate Exchange rate
 * @property int|null $FinancialPeriod The period of the transaction lines. The period should exist in the period date table
 * @property int|null $FinancialYear The financial year to which the entry belongs. The financial year should exist in the period date table
 * @property list<GeneralJournalEntryLine>|null $GeneralJournalEntryLines Collection of lines
 * @property string|null $JournalCode Code of Journal
 * @property string|null $JournalDescription Description of Journal
 * @property CarbonImmutable|null $Modified Last modified date
 * @property bool|null $Reversal Indicates that amounts are reversed, reversal allows to create correction entries with negative amounts on same side (debit/credit) as the o...
 * @property int|null $Status Status: 5 = Rejected, 20 = Open, 50 = Processed
 * @property string|null $StatusDescription Description of Status
 * @property int|null $Type Type: 10 = Opening balance, 90 = Other
 * @property string|null $TypeDescription Description of Type
 */
class GeneralJournalEntry extends Entity
{
    public const string PATH = 'generaljournalentry/GeneralJournalEntries';

    public const array METHODS = ['GET', 'POST', 'DELETE'];

    public const array KEY = ['EntryID'];

    public const ?string SCOPE = 'financial-accounting';

    public const bool WEBHOOK = true;

    public const array TYPES = [
        'EntryID' => 'guid',
        'Created' => 'datetime',
        'Currency' => 'string',
        'CustomField' => 'string',
        'Division' => 'int',
        'EntryNumber' => 'int',
        'ExchangeRate' => 'float',
        'FinancialPeriod' => 'int',
        'FinancialYear' => 'int',
        'JournalCode' => 'string',
        'JournalDescription' => 'string',
        'Modified' => 'datetime',
        'Reversal' => 'bool',
        'Status' => 'int',
        'StatusDescription' => 'string',
        'Type' => 'int',
        'TypeDescription' => 'string',
    ];

    public const array RELATIONS = [
        'GeneralJournalEntryLines' => GeneralJournalEntryLine::class,
    ];

    public const array REQUIRED = [
        'GeneralJournalEntryLines',
        'JournalCode',
    ];

    public const array READ_ONLY = [
        'Created',
        'CustomField',
        'Division',
        'JournalDescription',
        'Modified',
        'Status',
        'StatusDescription',
        'Type',
        'TypeDescription',
    ];
}
