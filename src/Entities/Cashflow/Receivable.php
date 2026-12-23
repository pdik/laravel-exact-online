<?php

declare(strict_types=1);

namespace Pdik\ExactOnline\Entities\Cashflow;

use Carbon\CarbonImmutable;
use Pdik\ExactOnline\Entities\Entity;

/**
 * /api/v1/{division}/cashflow/Receivables (GET, PUT)
 *
 * @see https://start.exactonline.nl/docs/HlpRestAPIResourcesDetails.aspx?name=CashflowReceivables
 *
 * @property string|null $ID Identifier of the receivable.
 * @property string|null $Account The customer from which the receivable will come.
 * @property string|null $AccountBankAccountID The bank account of the customer, from which the receivable will come.
 * @property string|null $AccountBankAccountNumber The bank account number of the customer, from which the receivable will come.
 * @property string|null $AccountCode The code of the customer from which the receivable will come.
 * @property string|null $AccountContact Contact person copied from the purchase invoice linked to the related purchase entry.
 * @property string|null $AccountContactName Name of the contact person of the customer.
 * @property string|null $AccountCountry Country code of the customer.
 * @property string|null $AccountName Name of the customer.
 * @property float|null $AmountDC The amount in default currency (division currency). Receivables are matched on this amount.
 * @property float|null $AmountDiscountDC The amount of the discount in the default currency.
 * @property float|null $AmountDiscountFC The amount of the discount. This is in the amount of the selected currency.
 * @property float|null $AmountFC The amount of the receivable. This is in the amount of the selected currency.
 * @property string|null $BankAccountID Own bank account to which the receivable will be done.
 * @property string|null $BankAccountNumber Own bank account number to which the receivable will be done.
 * @property string|null $CashflowTransactionBatchCode When processing receivables, all receivable with the same processing data are put in a batch. This field contains the code of that batch.
 * @property CarbonImmutable|null $Created Creation date.
 * @property string|null $Creator User ID of the creator.
 * @property string|null $CreatorFullName Name of the creator.
 * @property string|null $Currency The currency of the receivable. This currency can only deviate from the division currency if the module Currency is in the license.
 * @property string|null $Description Description.
 * @property string|null $DirectDebitMandate Direct Debit Mandate used to collect the receivable.
 * @property string|null $DirectDebitMandateDescription Description of the mandate.
 * @property int|null $DirectDebitMandatePaymentType Payment type of the mandate. 0 = One off payment 1 = Recurrent payment.
 * @property string|null $DirectDebitMandateReference Unique mandate reference.
 * @property int|null $DirectDebitMandateType Type of the mandate. 0 = Core 1 = Business-to-business.
 * @property CarbonImmutable|null $DiscountDueDate Date before which the payment by the customer must be done to be eligible for discount.
 * @property int|null $Division Division code.
 * @property string|null $Document Document that is created when processing collections. The bank export file is attached to the document.
 * @property int|null $DocumentNumber Number of the document.
 * @property string|null $DocumentSubject Subject of the document.
 * @property CarbonImmutable|null $DueDate Date before which the payment by the customer must be done.
 * @property CarbonImmutable|null $EndDate Date since when the receivable is no longer an outstanding item. This is the highest invoice date of all matched receivables.
 * @property int|null $EndPeriod Period since when the receivable is no longer an outstanding item. This is the highest period of all matched receivables.
 * @property string|null $EndToEndID The value of the tag 'EndToEndID' when generating a SEPA file.
 * @property int|null $EndYear Year (of period) since when the receivable is no longer an outstanding item. This is the highest year of all matched receivables. Used in co...
 * @property CarbonImmutable|null $EntryDate Processing date of the receivable.
 * @property string|null $EntryID The unique identifier for a set of receivables. A receivable can be split so that one part is received on a different date. In that case the...
 * @property int|null $EntryNumber Entry number of the linked transaction.
 * @property string|null $GLAccount G/L account of the payment. Must be of type 20 (Accounts receivable).
 * @property string|null $GLAccountCode Code of the G/L account.
 * @property string|null $GLAccountDescription Description of the G/L account.
 * @property CarbonImmutable|null $InvoiceDate Invoice date of the linked transaction.
 * @property int|null $InvoiceNumber Invoice number of the linked transaction.
 * @property int|null $IsBatchBooking Boolean indicating whether the receivable is part of a batch booking.
 * @property bool|null $IsFullyPaid Boolean indicating whether the receivable was fully paid by the customer.
 * @property string|null $Journal Journal of the linked transaction.
 * @property string|null $JournalDescription Description of the journal.
 * @property CarbonImmutable|null $LastPaymentDate Last payment date.
 * @property CarbonImmutable|null $Modified Last modified date.
 * @property string|null $Modifier User ID of modifier.
 * @property string|null $ModifierFullName Name of modifier.
 * @property int|null $OrderNumber Order number of the linked transaction.
 * @property string|null $PaymentCondition Payment condition of the linked transaction.
 * @property string|null $PaymentConditionDescription Description of the payment condition.
 * @property int|null $PaymentDays Number of days between invoice date and due date.
 * @property int|null $PaymentDaysDiscount Number of days between invoice date and due date of the discount.
 * @property float|null $PaymentDiscountPercentage Payment discount percentage.
 * @property string|null $PaymentInformationID PaymentInformationID tag from the SEPA xml file.
 * @property string|null $PaymentMethod Method of payment. B = On credit (default) I = Collection K = Cash V = Credit card
 * @property string|null $PaymentReference Payment reference for the receivable that may be included In the bank export file
 * @property float|null $RateFC Exchange rate from receivable currency to division currency. AmountFC * RateFC = AmountDC.
 * @property int|null $ReceivableBatchNumber Number assigned during the processing of receivables.
 * @property CarbonImmutable|null $ReceivableSelected Date and time since when the receivable is selected to be collected.
 * @property string|null $ReceivableSelector User who selected the receivable to be collected.
 * @property string|null $ReceivableSelectorFullName Name of the receivable selector.
 * @property int|null $Source The source of the receivable.
 * @property int|null $Status The status of the receivable. 20 = open 30 = selected - receivable is selected to be collected 40 = processed - collection has been done 50...
 * @property float|null $TransactionAmountDC Total amount of the linked transaction in default currency (division currency).
 * @property float|null $TransactionAmountFC Total amount of the linked transaction in the selected currency.
 * @property CarbonImmutable|null $TransactionDueDate Due date of the linked transaction.
 * @property string|null $TransactionEntryID Linked transaction. Use this as reference to SalesEntries.
 * @property string|null $TransactionID Linked transaction line. Use this as reference to SalesEntryLines.
 * @property bool|null $TransactionIsReversal Indicates if the linked transaction is a reversal entry.
 * @property int|null $TransactionReportingPeriod Period of the linked transaction.
 * @property int|null $TransactionReportingYear Year of the linked transaction.
 * @property int|null $TransactionStatus Status of the linked transaction.
 * @property int|null $TransactionType Type of the linked transaction.
 * @property string|null $YourRef Invoice number. In case the receivable belongs to a bank entry line and is matched with one invoice, YourRef is filled with the YourRef of t...
 */
class Receivable extends Entity
{
    public const string PATH = 'cashflow/Receivables';

    public const array METHODS = ['GET', 'PUT'];

    public const ?string SCOPE = 'financial-receivables';

    public const array TYPES = [
        'ID' => 'guid',
        'Account' => 'guid',
        'AccountBankAccountID' => 'guid',
        'AccountBankAccountNumber' => 'string',
        'AccountCode' => 'string',
        'AccountContact' => 'guid',
        'AccountContactName' => 'string',
        'AccountCountry' => 'string',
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
        'DirectDebitMandate' => 'guid',
        'DirectDebitMandateDescription' => 'string',
        'DirectDebitMandatePaymentType' => 'int',
        'DirectDebitMandateReference' => 'string',
        'DirectDebitMandateType' => 'int',
        'DiscountDueDate' => 'datetime',
        'Division' => 'int',
        'Document' => 'guid',
        'DocumentNumber' => 'int',
        'DocumentSubject' => 'string',
        'DueDate' => 'datetime',
        'EndDate' => 'datetime',
        'EndPeriod' => 'int',
        'EndToEndID' => 'string',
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
        'IsFullyPaid' => 'bool',
        'Journal' => 'string',
        'JournalDescription' => 'string',
        'LastPaymentDate' => 'datetime',
        'Modified' => 'datetime',
        'Modifier' => 'guid',
        'ModifierFullName' => 'string',
        'OrderNumber' => 'int',
        'PaymentCondition' => 'string',
        'PaymentConditionDescription' => 'string',
        'PaymentDays' => 'int',
        'PaymentDaysDiscount' => 'int',
        'PaymentDiscountPercentage' => 'float',
        'PaymentInformationID' => 'string',
        'PaymentMethod' => 'string',
        'PaymentReference' => 'string',
        'RateFC' => 'float',
        'ReceivableBatchNumber' => 'int',
        'ReceivableSelected' => 'datetime',
        'ReceivableSelector' => 'guid',
        'ReceivableSelectorFullName' => 'string',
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
        'AccountBankAccountID',
        'AccountBankAccountNumber',
        'AccountCode',
        'AccountContact',
        'AccountContactName',
        'AccountCountry',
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
        'DirectDebitMandate',
        'DirectDebitMandateDescription',
        'DirectDebitMandatePaymentType',
        'DirectDebitMandateReference',
        'DirectDebitMandateType',
        'DiscountDueDate',
        'Division',
        'Document',
        'DocumentNumber',
        'DocumentSubject',
        'DueDate',
        'EndDate',
        'EndPeriod',
        'EndToEndID',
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
        'IsFullyPaid',
        'Journal',
        'JournalDescription',
        'LastPaymentDate',
        'Modified',
        'Modifier',
        'ModifierFullName',
        'OrderNumber',
        'PaymentCondition',
        'PaymentConditionDescription',
        'PaymentDays',
        'PaymentDaysDiscount',
        'PaymentDiscountPercentage',
        'PaymentInformationID',
        'RateFC',
        'ReceivableBatchNumber',
        'ReceivableSelected',
        'ReceivableSelector',
        'ReceivableSelectorFullName',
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
