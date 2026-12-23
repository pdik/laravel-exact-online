<?php

declare(strict_types=1);

namespace Pdik\ExactOnline\Entities\Cashflow;

use Carbon\CarbonImmutable;
use Pdik\ExactOnline\Entities\Entity;

/**
 * /api/v1/{division}/cashflow/Payments (GET, PUT)
 *
 * @see https://start.exactonline.nl/docs/HlpRestAPIResourcesDetails.aspx?name=CashflowPayments
 *
 * @property string|null $ID Identifier of the payment.
 * @property string|null $Account The supplier to which the payment has to be done.
 * @property string|null $AccountBankAccountID The bank account of the supplier, to which the payment has to be done.
 * @property string|null $AccountBankAccountNumber The bank account number of the supplier, to which the payment has to be done.
 * @property string|null $AccountCode The code of the supplier to which the payment has to be done.
 * @property string|null $AccountContact Contact person copied from the purchase invoice linked to the related purchase entry. Used as prefered contact when sending reminders.
 * @property string|null $AccountContactName Name of the contact person of the supplier.
 * @property string|null $AccountName Name of the supplier.
 * @property float|null $AmountDC The amount in default currency (division currency). Payments are matched on this amount.
 * @property float|null $AmountDiscountDC The amount of the discount in the default currency.
 * @property float|null $AmountDiscountFC The amount of the discount. This is in the amount of the selected currency.
 * @property float|null $AmountFC The amount of the payment. This is in the amount of the selected currency.
 * @property string|null $BankAccountID Own bank account from which the payment must be done.
 * @property string|null $BankAccountNumber Own bank account number from which the payment must be done.
 * @property string|null $CashflowTransactionBatchCode When processing payments, all payments with the same processing data are put in a batch. This field contains the code of that batch.
 * @property CarbonImmutable|null $Created Creation date.
 * @property string|null $Creator User ID of the creator.
 * @property string|null $CreatorFullName Name of the creator.
 * @property string|null $Currency The currency of the payment. This currency can only deviate from the division currency if the module Currency is in the license.
 * @property string|null $Description Extra description for the payment that may be included in the bank export file.
 * @property CarbonImmutable|null $DiscountDueDate Date before which the payment must be done to be eligible for discount.
 * @property int|null $Division Division code.
 * @property string|null $Document Document that is created when processing payments. The bank export file is attached to the document.
 * @property int|null $DocumentNumber Number of the document.
 * @property string|null $DocumentSubject Subject of the document.
 * @property CarbonImmutable|null $DueDate Date before which the payment must be done.
 * @property CarbonImmutable|null $EndDate Date since when the payment is no longer an outstanding item. This is the highest invoice date of all matched payments.
 * @property int|null $EndPeriod Period since when the payment is no longer an outstanding item. This is the highest period of all matched payments.
 * @property int|null $EndYear Year (of period) since when the payment is no longer an outstanding item. This is the highest year of all matched payments. Used in combinat...
 * @property CarbonImmutable|null $EntryDate Processing date of the payment.
 * @property string|null $EntryID The unique identifier for a set of payments. A payment can be split so that one part is paid on a different date. In that case the two recor...
 * @property int|null $EntryNumber Entry number of the linked transaction.
 * @property string|null $GLAccount G/L account of the payment. Must be of type 22 (Accounts payable).
 * @property string|null $GLAccountCode Code of the G/L account.
 * @property string|null $GLAccountDescription Description of the G/L account.
 * @property CarbonImmutable|null $InvoiceDate Invoice date of the linked transaction.
 * @property int|null $InvoiceNumber Invoice number of the linked transaction.
 * @property int|null $IsBatchBooking Boolean indicating whether the payment is part of a batch booking.
 * @property string|null $Journal Journal of the linked transaction.
 * @property string|null $JournalDescription Description of the journal.
 * @property CarbonImmutable|null $Modified Last modified date.
 * @property string|null $Modifier User ID of modifier.
 * @property string|null $ModifierFullName Name of modifier.
 * @property int|null $PaymentBatchNumber Number assigned during the of processing payments. When payments are processed a bank export file is created. This file contains one or more...
 * @property string|null $PaymentCondition Payment condition of the linked transaction.
 * @property string|null $PaymentConditionDescription Description of the payment condition.
 * @property CarbonImmutable|null $PaymentDateProposal Payment date proposal.
 * @property int|null $PaymentDays Number of days between invoice date and due date.
 * @property int|null $PaymentDaysDiscount Number of days between invoice date and due date of the discount.
 * @property float|null $PaymentDiscountPercentage Payment discount percentage.
 * @property string|null $PaymentMethod Method of payment. B = On credit (default) I = Collection K = Cash V = Credit card.
 * @property string|null $PaymentReference Payment reference for the payment that may be included in the bank export file.
 * @property CarbonImmutable|null $PaymentSelected Date and time since when the payment is selected to be paid.
 * @property string|null $PaymentSelector User who selected the payment to be paid.
 * @property string|null $PaymentSelectorFullName Name of the payment selector.
 * @property float|null $RateFC Exchange rate from payment currency to division currency. AmountFC * RateFC = AmountDC.
 * @property int|null $Source The source of the payment.
 * @property int|null $Status The status of the payment. 20 = open 30 = selected - payment is selected to be paid 40 = processed - payment has been done 50 = matched - pa...
 * @property float|null $TransactionAmountDC Total amount of the linked transaction in default currency (division currency).
 * @property float|null $TransactionAmountFC Total amount of the linked transaction in the selected currency.
 * @property CarbonImmutable|null $TransactionDueDate Due date of the linked transaction.
 * @property string|null $TransactionEntryID Linked transaction. Use this as reference to PurchaseEntries.
 * @property string|null $TransactionID Linked transaction line. Use this as reference to PurchaseEntryLines
 * @property bool|null $TransactionIsReversal Indicates if the linked transaction is a reversal entry.
 * @property int|null $TransactionReportingPeriod Period of the linked transaction.
 * @property int|null $TransactionReportingYear Year of the linked transaction.
 * @property int|null $TransactionStatus Status of the linked transaction.
 * @property int|null $TransactionType Type of the linked transaction.
 * @property string|null $YourRef Invoice number of the supplier. In case the payment belongs to a bank entry line and is matched with one invoice, YourRef is filled with the...
 */
class Payment extends Entity
{
    public const string PATH = 'cashflow/Payments';

    public const array METHODS = ['GET', 'PUT'];

    public const ?string SCOPE = 'financial-cashflow';

    public const array TYPES = [
        'ID' => 'guid',
        'Account' => 'guid',
        'AccountBankAccountID' => 'guid',
        'AccountBankAccountNumber' => 'string',
        'AccountCode' => 'string',
        'AccountContact' => 'guid',
        'AccountContactName' => 'string',
        'AccountName' => 'string',
        'AmountDC' => 'float',
        'AmountDiscountDC' => 'float',
        'AmountDiscountFC' => 'float',
        'AmountFC' => 'float',
        'BankAccountID' => 'guid',
        'BankAccountNumber' => 'string',
        'CashflowTransactionBatchCode' => 'string',
        'Created' => 'datetime',
        'Creator' => 'guid',
        'CreatorFullName' => 'string',
        'Currency' => 'string',
        'Description' => 'string',
        'DiscountDueDate' => 'datetime',
        'Division' => 'int',
        'Document' => 'guid',
        'DocumentNumber' => 'int',
        'DocumentSubject' => 'string',
        'DueDate' => 'datetime',
        'EndDate' => 'datetime',
        'EndPeriod' => 'int',
        'EndYear' => 'int',
        'EntryDate' => 'datetime',
        'EntryID' => 'guid',
        'EntryNumber' => 'int',
        'GLAccount' => 'guid',
        'GLAccountCode' => 'string',
        'GLAccountDescription' => 'string',
        'InvoiceDate' => 'datetime',
        'InvoiceNumber' => 'int',
        'IsBatchBooking' => 'int',
        'Journal' => 'string',
        'JournalDescription' => 'string',
        'Modified' => 'datetime',
        'Modifier' => 'guid',
        'ModifierFullName' => 'string',
        'PaymentBatchNumber' => 'int',
        'PaymentCondition' => 'string',
        'PaymentConditionDescription' => 'string',
        'PaymentDateProposal' => 'datetime',
        'PaymentDays' => 'int',
        'PaymentDaysDiscount' => 'int',
        'PaymentDiscountPercentage' => 'float',
        'PaymentMethod' => 'string',
        'PaymentReference' => 'string',
        'PaymentSelected' => 'datetime',
        'PaymentSelector' => 'guid',
        'PaymentSelectorFullName' => 'string',
        'RateFC' => 'float',
        'Source' => 'int',
        'Status' => 'int',
        'TransactionAmountDC' => 'float',
        'TransactionAmountFC' => 'float',
        'TransactionDueDate' => 'datetime',
        'TransactionEntryID' => 'guid',
        'TransactionID' => 'guid',
        'TransactionIsReversal' => 'bool',
        'TransactionReportingPeriod' => 'int',
        'TransactionReportingYear' => 'int',
        'TransactionStatus' => 'int',
        'TransactionType' => 'int',
        'YourRef' => 'string',
    ];

    public const array READ_ONLY = [
        'Account',
        'AccountBankAccountNumber',
        'AccountCode',
        'AccountContact',
        'AccountContactName',
        'AccountName',
        'AmountDC',
        'AmountDiscountDC',
        'AmountDiscountFC',
        'AmountFC',
        'BankAccountID',
        'BankAccountNumber',
        'CashflowTransactionBatchCode',
        'Created',
        'Creator',
        'CreatorFullName',
        'Currency',
        'DiscountDueDate',
        'Division',
        'Document',
        'DocumentNumber',
        'DocumentSubject',
        'DueDate',
        'EndDate',
        'EndPeriod',
        'EndYear',
        'EntryDate',
        'EntryID',
        'EntryNumber',
        'GLAccount',
        'GLAccountCode',
        'GLAccountDescription',
        'InvoiceDate',
        'InvoiceNumber',
        'IsBatchBooking',
        'Journal',
        'JournalDescription',
        'Modified',
        'Modifier',
        'ModifierFullName',
        'PaymentBatchNumber',
        'PaymentCondition',
        'PaymentConditionDescription',
        'PaymentDateProposal',
        'PaymentDays',
        'PaymentDaysDiscount',
        'PaymentDiscountPercentage',
        'PaymentSelected',
        'PaymentSelector',
        'PaymentSelectorFullName',
        'RateFC',
        'Source',
        'Status',
        'TransactionAmountDC',
        'TransactionAmountFC',
        'TransactionDueDate',
        'TransactionEntryID',
        'TransactionID',
        'TransactionIsReversal',
        'TransactionReportingPeriod',
        'TransactionReportingYear',
        'TransactionStatus',
        'TransactionType',
        'YourRef',
    ];

    public const array CREATE_ONLY = [
        'ID',
    ];
}
