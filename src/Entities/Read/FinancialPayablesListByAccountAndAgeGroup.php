<?php

declare(strict_types=1);

namespace Pdik\ExactOnline\Entities\Read;

use Carbon\CarbonImmutable;
use Pdik\ExactOnline\Entities\Entity;

/**
 * /api/v1/{division}/read/financial/PayablesListByAccountAndAgeGroup (GET)
 *
 * @see https://start.exactonline.nl/docs/HlpRestAPIResourcesDetails.aspx?name=ReadFinancialPayablesListByAccountAndAgeGroup
 *
 * @property int|null $HID Primary key, human readable ID
 * @property string|null $AccountCode Code of Account
 * @property string|null $AccountId Reference to the account
 * @property string|null $AccountName Name of Account
 * @property float|null $Amount Amount
 * @property float|null $AmountInTransit Amount in transit - The amount that you have requested your bank to pay
 * @property int|null $ApprovalStatus Approval status: null - Invoice was entered before approval functionality was activated (treated as Approved for payments) 1 - N/A (used for...
 * @property string|null $CurrencyCode Code of Currency
 * @property string|null $Description Description
 * @property CarbonImmutable|null $DueDate Date the invoice is due (This due date is not the discount due date)
 * @property int|null $EntryNumber The entry number of this payment term corresponding purchase/cashflow entry
 * @property string|null $Id Obsolete
 * @property CarbonImmutable|null $InvoiceDate The date of the invoice or the date when money is paid to the supplier
 * @property int|null $InvoiceNumber For purchase entry, it would be the entrynumber. For the cashflow entry, it will be entrynumber of an invoice which this payment is for
 * @property string|null $JournalCode Code of Journal
 * @property string|null $JournalDescription Description of Journal
 * @property mixed $Notes Notes collection
 * @property string|null $YourRef Purchase invoice Your Reference number. Will be null if it is a cashflow entry
 */
class FinancialPayablesListByAccountAndAgeGroup extends Entity
{
    public const string PATH = 'read/financial/PayablesListByAccountAndAgeGroup';

    public const array METHODS = ['GET'];

    public const array KEY = ['HID'];

    public const ?string SCOPE = 'financial-payables';

    public const array TYPES = [
        'HID' => 'int64',
        'AccountCode' => 'string',
        'AccountId' => 'guid',
        'AccountName' => 'string',
        'Amount' => 'float',
        'AmountInTransit' => 'float',
        'ApprovalStatus' => 'int',
        'CurrencyCode' => 'string',
        'Description' => 'string',
        'DueDate' => 'datetime',
        'EntryNumber' => 'int',
        'Id' => 'guid',
        'InvoiceDate' => 'datetime',
        'InvoiceNumber' => 'int',
        'JournalCode' => 'string',
        'JournalDescription' => 'string',
        'Notes' => 'mixed',
        'YourRef' => 'string',
    ];
}
