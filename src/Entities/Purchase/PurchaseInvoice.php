<?php

declare(strict_types=1);

namespace Pdik\ExactOnline\Entities\Purchase;

use Carbon\CarbonImmutable;
use Pdik\ExactOnline\Entities\Entity;

/**
 * /api/v1/{division}/purchase/PurchaseInvoices (GET, POST, PUT, DELETE)
 *
 * @see https://start.exactonline.nl/docs/HlpRestAPIResourcesDetails.aspx?name=PurchasePurchaseInvoices
 *
 * @property string|null $ID A guid that is the unique identifier of the purchase invoice.
 * @property float|null $Amount The amount including VAT in the foreign currency.
 * @property string|null $ContactPerson Guid identifying the contact person of the supplier.
 * @property string|null $Currency The code of the currency of the invoiced amount.
 * @property string|null $Description The description of the invoice.
 * @property string|null $Document Guid identifying a document that is attached to the invoice.
 * @property CarbonImmutable|null $DueDate The date before which the invoice has to be paid. This by default will be set according to the payment condition.
 * @property int|null $EntryNumber The unique number of the purchase invoice. The entry number is based on a setting in the purchase journal and incremented for each new purch...
 * @property float|null $ExchangeRate The exchange rate between the invoice currency and the default currency of the division.
 * @property int|null $FinancialPeriod The financial period in which the invoice is entered.
 * @property int|null $FinancialYear The financial year in which the invoice is entered.
 * @property CarbonImmutable|null $InvoiceDate The date on which the supplier entered the invoice.
 * @property string|null $Journal The code of the purchase journal in which the invoice is entered.
 * @property CarbonImmutable|null $Modified The date and time the invoice was last modified.
 * @property string|null $PaymentCondition The code of the payment condition that is used to calculate the due date and discount.
 * @property string|null $PaymentReference Unique reference to match payments and invoices.
 * @property list<PurchaseInvoiceLine>|null $PurchaseInvoiceLines The collection of lines that belong to the purchase invoice.
 * @property string|null $Remarks The user can enter remarks related to the invoice here.
 * @property int|null $Source Indicates the origin of the invoice. 1 Manual entry, 3 Purchase invoice, 4 Purchase order, 5 Web service.
 * @property int|null $Status The status of the invoice. 10 Draft, 20 Open, 50 Processed.
 * @property string|null $Supplier Guid that identifies the supplier.
 * @property int|null $Type Indicates the type of the purchase invoice. 8030 Direct purchase invoice, 8031 Direct purchase invoice (Credit), 8033 Purchase invoice, 8034...
 * @property float|null $VATAmount The total VAT amount of the purchase invoice.
 * @property string|null $Warehouse Guid that identifies the warehouse that will receive the purchased goods. This is mandatory for creating a direct purchase invoice except fo...
 * @property string|null $YourRef The invoice number provided by the supplier.
 */
class PurchaseInvoice extends Entity
{
    public const string PATH = 'purchase/PurchaseInvoices';

    public const array METHODS = ['GET', 'POST', 'PUT', 'DELETE'];

    public const ?string SCOPE = 'purchase-invoices';

    public const array TYPES = [
        'ID' => 'guid',
        'Amount' => 'float',
        'ContactPerson' => 'guid',
        'Currency' => 'string',
        'Description' => 'string',
        'Document' => 'guid',
        'DueDate' => 'datetime',
        'EntryNumber' => 'int',
        'ExchangeRate' => 'float',
        'FinancialPeriod' => 'int',
        'FinancialYear' => 'int',
        'InvoiceDate' => 'datetime',
        'Journal' => 'string',
        'Modified' => 'datetime',
        'PaymentCondition' => 'string',
        'PaymentReference' => 'string',
        'Remarks' => 'string',
        'Source' => 'int',
        'Status' => 'int',
        'Supplier' => 'guid',
        'Type' => 'int',
        'VATAmount' => 'float',
        'Warehouse' => 'guid',
        'YourRef' => 'string',
    ];

    public const array RELATIONS = [
        'PurchaseInvoiceLines' => PurchaseInvoiceLine::class,
    ];

    public const array REQUIRED = [
        'Journal',
        'PurchaseInvoiceLines',
        'Supplier',
        'Type',
    ];

    public const array READ_ONLY = [
        'Amount',
        'EntryNumber',
        'Modified',
        'Source',
        'Status',
        'VATAmount',
    ];

    public const array CREATE_ONLY = [
        'ID',
        'PurchaseInvoiceLines',
    ];
}
