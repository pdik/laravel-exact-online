<?php

declare(strict_types=1);

namespace Pdik\ExactOnline\Entities\SalesInvoice;

use Pdik\ExactOnline\Entities\Entity;

/**
 * /api/v1/{division}/salesinvoice/SalesOrderID (POST)
 *
 * @see https://start.exactonline.nl/docs/HlpRestAPIResourcesDetails.aspx?name=SalesInvoiceSalesOrderID
 *
 * @property string|null $ID Use this ID to pass sales order IDs in a POST to InvoiceSalesOrders
 */
class SalesOrderID extends Entity
{
    public const string PATH = 'salesinvoice/SalesOrderID';

    public const array METHODS = ['POST'];

    public const ?string SCOPE = 'sales-orders';

    public const array TYPES = [
        'ID' => 'guid',
    ];
}
