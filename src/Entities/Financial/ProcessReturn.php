<?php

declare(strict_types=1);

namespace Pdik\ExactOnline\Entities\Financial;

use Pdik\ExactOnline\Entities\Entity;

/**
 * /api/v1/{division}/financial/ProcessReturn (POST)
 *
 * @see https://start.exactonline.nl/docs/HlpRestAPIResourcesDetails.aspx?name=FinancialProcessReturn
 *
 * @property string|null $Request Reference to request.
 * @property bool|null $Processed Indicates if the status change was processed
 * @property int|null $Status The status of the request : 5 - Rejected, 50 - Processed
 */
class ProcessReturn extends Entity
{
    public const string PATH = 'financial/ProcessReturn';

    public const array METHODS = ['POST'];

    public const array KEY = ['Request'];

    public const ?string SCOPE = 'financial-returns';

    public const array TYPES = [
        'Request' => 'guid',
        'Processed' => 'bool',
        'Status' => 'int',
    ];

    public const array REQUIRED = [
        'Request',
        'Status',
    ];

    public const array READ_ONLY = [
        'Processed',
    ];
}
