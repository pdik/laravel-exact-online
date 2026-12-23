<?php

declare(strict_types=1);

namespace Pdik\ExactOnline\Entities\Crm;

use Carbon\CarbonImmutable;
use Pdik\ExactOnline\Entities\Entity;

/**
 * /api/v1/{division}/crm/PrintQuotation (POST)
 *
 * @see https://start.exactonline.nl/docs/HlpRestAPIResourcesDetails.aspx?name=CRMPrintQuotation
 *
 * @property string|null $QuotationID Identifier of the quotation
 * @property int|null $Division Division code
 * @property string|null $Document Contains the id of the document that was created
 * @property string|null $DocumentCreationError Contains the error message if an error occurred during the creation of the document
 * @property string|null $DocumentCreationSuccess Contains information if a document was successfully created
 * @property string|null $DocumentLayout Based on this layout a PDF is created and attached to an Exact Online document and an email. In case it is not specified, the default layout...
 * @property string|null $EmailCreationError Contains the error message if an error occurred during the creation of the Email
 * @property string|null $EmailLayout Based on this layout the email text is produced. In case it is not specified, the default layout is used.
 * @property string|null $ExtraText Extra text that can be added to the printed document and email
 * @property CarbonImmutable|null $QuotationDate Date of the quotation printed
 * @property bool|null $SendEmailToCustomer Set to True if an email containing the quotation should be sent to the customer
 * @property string|null $SenderEmailAddress Email address from which the email will be sent. If not specified, the company email address will be used.
 */
class PrintQuotation extends Entity
{
    public const string PATH = 'crm/PrintQuotation';

    public const array METHODS = ['POST'];

    public const array KEY = ['QuotationID'];

    public const ?string SCOPE = 'crm-quotes';

    public const array TYPES = [
        'QuotationID' => 'guid',
        'Division' => 'int',
        'Document' => 'guid',
        'DocumentCreationError' => 'string',
        'DocumentCreationSuccess' => 'string',
        'DocumentLayout' => 'guid',
        'EmailCreationError' => 'string',
        'EmailLayout' => 'guid',
        'ExtraText' => 'string',
        'QuotationDate' => 'datetime',
        'SendEmailToCustomer' => 'bool',
        'SenderEmailAddress' => 'string',
    ];

    public const array REQUIRED = [
        'QuotationID',
    ];

    public const array READ_ONLY = [
        'Division',
        'Document',
        'DocumentCreationError',
        'DocumentCreationSuccess',
        'EmailCreationError',
        'SenderEmailAddress',
    ];
}
