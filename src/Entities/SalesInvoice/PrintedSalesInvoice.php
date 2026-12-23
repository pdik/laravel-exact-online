<?php

declare(strict_types=1);

namespace Pdik\ExactOnline\Entities\SalesInvoice;

use Carbon\CarbonImmutable;
use Pdik\ExactOnline\Entities\Entity;

/**
 * /api/v1/{division}/salesinvoice/PrintedSalesInvoices (POST)
 *
 * @see https://start.exactonline.nl/docs/HlpRestAPIResourcesDetails.aspx?name=SalesInvoicePrintedSalesInvoices
 *
 * @property string|null $InvoiceID Primary key, Reference to EntryID of SalesInvoice
 * @property int|null $Division Division code
 * @property string|null $Document Contains the id of the document that was created
 * @property string|null $DocumentCreationError Contains the error message if an error occurred during the creation of the document
 * @property string|null $DocumentCreationSuccess Contains information if a document was succesfully created
 * @property string|null $DocumentLayout Based on this layout a PDF is created and attached to an Exact Online document and an email
 * @property string|null $EmailCreationError Contains the error message if an error occurred during the creation of the email
 * @property string|null $EmailCreationSuccess Contains confirmation that an email was sent. If an email cannot be delivered this property will still show confirmation that the email was...
 * @property string|null $EmailLayout Based on this layout the email text is produced
 * @property string|null $ExtraText Extra text that can be added to the printed document and email
 * @property CarbonImmutable|null $InvoiceDate Date of the invoice
 * @property string|null $PeppolCreationError Contains the error message if an error occurred during the sending via peppol
 * @property string|null $PeppolCreationSuccess Contains information if sending via peppol was succesfully sent
 * @property string|null $PostboxMessageCreationError Contains the error message if an error occurred during the sending of a postbox message
 * @property string|null $PostboxMessageCreationSuccess Contains information if a postbox message was succesfully sent
 * @property string|null $PostboxSender The postbox from where the message is sent
 * @property int|null $ReportingPeriod Reporting period
 * @property int|null $ReportingYear Reporting year
 * @property bool|null $SendEmailToCustomer Set to True if an email containing the invoice should be sent to the invoice customer. This option overrules SendInvoiceToCustomerPostbox.
 * @property string|null $SenderEmailAddress Email address from which the email will be sent. If not specified, the company email address will be used.
 * @property bool|null $SendInvoiceToCustomerPostbox Set to True if a postbox message containing the invoice should be sent to the invoice customer Take notes: The digital postbox option only a...
 * @property bool|null $SendInvoiceViaPeppol Set to True if the invoice should be sent via peppol to the invoice customer.
 * @property bool|null $SendOutputBasedOnAccount Set to True if the output preference should be taken from the account. It will be either Document only, Email, Digital postbox or Peppol. Th...
 */
class PrintedSalesInvoice extends Entity
{
    public const string PATH = 'salesinvoice/PrintedSalesInvoices';

    public const array METHODS = ['POST'];

    public const array KEY = ['InvoiceID'];

    public const ?string SCOPE = 'sales-invoices';

    public const array TYPES = [
        'InvoiceID' => 'guid',
        'Division' => 'int',
        'Document' => 'guid',
        'DocumentCreationError' => 'string',
        'DocumentCreationSuccess' => 'string',
        'DocumentLayout' => 'guid',
        'EmailCreationError' => 'string',
        'EmailCreationSuccess' => 'string',
        'EmailLayout' => 'guid',
        'ExtraText' => 'string',
        'InvoiceDate' => 'datetime',
        'PeppolCreationError' => 'string',
        'PeppolCreationSuccess' => 'string',
        'PostboxMessageCreationError' => 'string',
        'PostboxMessageCreationSuccess' => 'string',
        'PostboxSender' => 'guid',
        'ReportingPeriod' => 'int',
        'ReportingYear' => 'int',
        'SendEmailToCustomer' => 'bool',
        'SenderEmailAddress' => 'string',
        'SendInvoiceToCustomerPostbox' => 'bool',
        'SendInvoiceViaPeppol' => 'bool',
        'SendOutputBasedOnAccount' => 'bool',
    ];

    public const array REQUIRED = [
        'InvoiceID',
    ];

    public const array READ_ONLY = [
        'Division',
        'Document',
        'DocumentCreationError',
        'DocumentCreationSuccess',
        'EmailCreationError',
        'EmailCreationSuccess',
        'PeppolCreationError',
        'PeppolCreationSuccess',
        'PostboxMessageCreationError',
        'PostboxMessageCreationSuccess',
    ];
}
