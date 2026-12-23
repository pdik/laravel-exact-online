<?php

declare(strict_types=1);

namespace Pdik\ExactOnline\Entities\Read;

use Pdik\ExactOnline\Entities\Entity;

/**
 * /api/v1/{division}/read/salesinvoice/InvoiceSalesOrderResult (GET)
 *
 * @see https://start.exactonline.nl/docs/HlpRestAPIResourcesDetails.aspx?name=ReadSalesInvoiceInvoiceSalesOrderResult
 *
 * @property string|null $ProcessID Use to get the InvoiceSalesOrders result
 * @property string|null $Errors Error messages when process invoicesalesorder background job.
 * @property int|null $NumberOfCreatedInvoices Number of invoices successfully created.
 * @property int|null $NumberOfFailedInvoices Number of invoices failed to create.
 * @property string|null $Status Status of the process invoicesalesorder background job. Status of the background job: 20 = Waiting, 30 = Busy, 50 = Finished, 40 = Technical...
 */
class SalesInvoiceInvoiceSalesOrderResult extends Entity
{
    public const string PATH = 'read/salesinvoice/InvoiceSalesOrderResult';

    public const array METHODS = ['GET'];

    public const array KEY = ['ProcessID'];

    public const ?string SCOPE = 'sales-orders';

    public const array TYPES = [
        'ProcessID' => 'guid',
        'Errors' => 'string',
        'NumberOfCreatedInvoices' => 'int',
        'NumberOfFailedInvoices' => 'int',
        'Status' => 'string',
    ];
}
