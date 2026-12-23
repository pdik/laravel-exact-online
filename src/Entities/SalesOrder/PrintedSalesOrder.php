<?php

declare(strict_types=1);

namespace Pdik\ExactOnline\Entities\SalesOrder;

use Pdik\ExactOnline\Entities\Entity;

/**
 * /api/v1/{division}/salesorder/PrintedSalesOrders (POST)
 *
 * @see https://start.exactonline.nl/docs/HlpRestAPIResourcesDetails.aspx?name=SalesOrderPrintedSalesOrders
 *
 * @property string|null $OrderId Primary key, Reference to OrderID of SalesOrder
 * @property int|null $Division Division code
 * @property string|null $Document Contains the id of the document that was created
 * @property string|null $DocumentCreationError Contains the error message if an error occurred during the creation of the document
 * @property string|null $DocumentCreationSuccess Contains information if a document was succesfully created
 * @property string|null $DocumentLayout Based on this layout a PDF is created and attached to an Exact Online document and an email
 * @property string|null $EmailCreationError Contains the error message if an error occurred during the creation of the email
 * @property string|null $EmailCreationSuccess Contains confirmation that an email was sent. If an email cannot be delivered this property will still show confirmation that the email was...
 * @property string|null $EmailLayout Based on this layout the email text is produced
 * @property string|null $ExtraText Extra text that can be added to the printed document and email
 * @property bool|null $SendEmailToCustomer Set to True if an email containing the sales order should be sent to the customer
 * @property string|null $SenderEmailAddress Email address from which the email will be sent. If not specified, the company email address will be used.
 */
class PrintedSalesOrder extends Entity
{
    public const string PATH = 'salesorder/PrintedSalesOrders';

    public const array METHODS = ['POST'];

    public const array KEY = ['OrderId'];

    public const ?string SCOPE = 'sales-orders';

    public const array TYPES = [
        'OrderId' => 'guid',
        'Division' => 'int',
        'Document' => 'guid',
        'DocumentCreationError' => 'string',
        'DocumentCreationSuccess' => 'string',
        'DocumentLayout' => 'guid',
        'EmailCreationError' => 'string',
        'EmailCreationSuccess' => 'string',
        'EmailLayout' => 'guid',
        'ExtraText' => 'string',
        'SendEmailToCustomer' => 'bool',
        'SenderEmailAddress' => 'string',
    ];

    public const array REQUIRED = [
        'OrderId',
    ];

    public const array READ_ONLY = [
        'Division',
        'Document',
        'DocumentCreationError',
        'DocumentCreationSuccess',
        'EmailCreationError',
        'EmailCreationSuccess',
    ];
}
