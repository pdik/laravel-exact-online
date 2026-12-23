<?php

declare(strict_types=1);

namespace Pdik\ExactOnline\Entities\SalesInvoice;

use Carbon\CarbonImmutable;
use Pdik\ExactOnline\Entities\Entity;

/**
 * /api/v1/{division}/salesinvoice/InvoiceSalesOrders (POST)
 *
 * @see https://start.exactonline.nl/docs/HlpRestAPIResourcesDetails.aspx?name=SalesInvoiceInvoiceSalesOrders
 *
 * @property string|null $ID Primary key
 * @property int|null $CreateMode Invoice creation mode- 0: Per customer 1: Per sales order
 * @property int|null $DeliveryNumber Stock entries entry number.
 * @property CarbonImmutable|null $EndDate Stock entries entry end date.
 * @property string|null $Errors Obsolete
 * @property int|null $InvoiceMode Invoice quantity processing mode- 0:By quantity delivered 1:By quantity ordered.
 * @property string|null $JournalCode Code of Journal
 * @property int|null $Mode Obsolete
 * @property int|null $NumberOfCreatedInvoices Obsolete
 * @property int|null $NumberOfFailedInvoices Obsolete
 * @property string|null $ProcessID Used in Endpoint [Invoicesalesordersresult] to Get the results
 * @property list<SalesOrderID>|null $SalesOrderIDs Collection of Sales order IDs.
 * @property CarbonImmutable|null $StartDate Stock entries entry start date.
 * @property CarbonImmutable|null $UserInvoiceDate Possibility to override the InvoiceDate during creation of sales invoice from sales orders. Works only for integration with Intuit QuickBook...
 */
class InvoiceSalesOrder extends Entity
{
    public const string PATH = 'salesinvoice/InvoiceSalesOrders';

    public const array METHODS = ['POST'];

    public const ?string SCOPE = 'sales-orders';

    public const array TYPES = [
        'ID' => 'guid',
        'CreateMode' => 'int',
        'DeliveryNumber' => 'int',
        'EndDate' => 'datetime',
        'Errors' => 'string',
        'InvoiceMode' => 'int',
        'JournalCode' => 'string',
        'Mode' => 'int',
        'NumberOfCreatedInvoices' => 'int',
        'NumberOfFailedInvoices' => 'int',
        'ProcessID' => 'guid',
        'StartDate' => 'datetime',
        'UserInvoiceDate' => 'datetime',
    ];

    public const array RELATIONS = [
        'SalesOrderIDs' => SalesOrderID::class,
    ];

    public const array REQUIRED = [
        'CreateMode',
        'InvoiceMode',
        'JournalCode',
        'SalesOrderIDs',
    ];

    public const array READ_ONLY = [
        'Errors',
        'NumberOfCreatedInvoices',
        'NumberOfFailedInvoices',
        'ProcessID',
    ];
}
