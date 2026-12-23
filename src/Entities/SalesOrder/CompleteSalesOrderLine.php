<?php

declare(strict_types=1);

namespace Pdik\ExactOnline\Entities\SalesOrder;

use Pdik\ExactOnline\Entities\Entity;

/**
 * /api/v1/{division}/salesorder/CompleteSalesOrderLine (POST)
 *
 * @see https://start.exactonline.nl/docs/HlpRestAPIResourcesDetails.aspx?name=SalesOrderCompleteSalesOrderLine
 *
 * @property string|null $ID Primary key; sales order line ID
 * @property bool|null $CompleteDelivery Complete the remaining goods delivery. Values: true or false. Default = false
 * @property bool|null $CompleteInvoice Complete the outstanding invoice amount. Values:true or false. Default = false
 * @property int|null $Division Division code
 * @property string|null $ErrorMessage Contains the error message if an error occurred during the completing of the sales order line.
 * @property string|null $SuccessMessage Contains information if the sales order line was successfully completed.
 */
class CompleteSalesOrderLine extends Entity
{
    public const string PATH = 'salesorder/CompleteSalesOrderLine';

    public const array METHODS = ['POST'];

    public const ?string SCOPE = 'sales-orders';

    public const array TYPES = [
        'ID' => 'guid',
        'CompleteDelivery' => 'bool',
        'CompleteInvoice' => 'bool',
        'Division' => 'int',
        'ErrorMessage' => 'string',
        'SuccessMessage' => 'string',
    ];

    public const array REQUIRED = [
        'ID',
    ];

    public const array READ_ONLY = [
        'ErrorMessage',
        'SuccessMessage',
    ];
}
