<?php

declare(strict_types=1);

namespace Pdik\ExactOnline\Entities\SalesOrder;

use Pdik\ExactOnline\Entities\Entity;

/**
 * /api/v1/{division}/salesorder/CompleteSalesOrder (POST)
 *
 * @see https://start.exactonline.nl/docs/HlpRestAPIResourcesDetails.aspx?name=SalesOrderCompleteSalesOrder
 *
 * @property string|null $OrderID Sales order entry ID.
 * @property bool|null $CompleteDelivery Complete the remaining goods delivery. Values: true or false. Default = false
 * @property bool|null $CompleteInvoice Complete the outstanding invoice amount. Values: true or false. Default = false
 * @property int|null $Division Division code.
 * @property string|null $ErrorMessage Contains the error message if an error occurred during the completing of the sales order.
 * @property string|null $SuccessMessage Contains information if the sales order was successfully completed.
 */
class CompleteSalesOrder extends Entity
{
    public const string PATH = 'salesorder/CompleteSalesOrder';

    public const array METHODS = ['POST'];

    public const array KEY = ['OrderID'];

    public const ?string SCOPE = 'sales-orders';

    public const array TYPES = [
        'OrderID' => 'guid',
        'CompleteDelivery' => 'bool',
        'CompleteInvoice' => 'bool',
        'Division' => 'int',
        'ErrorMessage' => 'string',
        'SuccessMessage' => 'string',
    ];

    public const array REQUIRED = [
        'OrderID',
    ];

    public const array READ_ONLY = [
        'Division',
        'ErrorMessage',
        'SuccessMessage',
    ];
}
