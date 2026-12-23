<?php

declare(strict_types=1);

namespace Pdik\ExactOnline\Entities\Logistics;

use Pdik\ExactOnline\Entities\Entity;

/**
 * /api/v1/{division}/logistics/Incoterms (GET)
 *
 * @see https://start.exactonline.nl/docs/HlpRestAPIResourcesDetails.aspx?name=LogisticsIncoterms
 *
 * @property int|null $ID ID of Property
 * @property string|null $Code Code of Incoterm
 * @property string|null $Description Description of Incoterm
 * @property int|null $Version Version of Incoterm
 */
class Incoterm extends Entity
{
    public const string PATH = 'logistics/Incoterms';

    public const array METHODS = ['GET'];

    public const ?string SCOPE = 'crm-quotes sales-orders sales-invoices purchase-orders';

    public const array TYPES = [
        'ID' => 'int',
        'Code' => 'string',
        'Description' => 'string',
        'Version' => 'int',
    ];
}
