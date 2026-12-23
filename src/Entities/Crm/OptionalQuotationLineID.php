<?php

declare(strict_types=1);

namespace Pdik\ExactOnline\Entities\Crm;

use Pdik\ExactOnline\Entities\Entity;

/**
 * /api/v1/{division}/crm/OptionalQuotationLineID (POST)
 *
 * @see https://start.exactonline.nl/docs/HlpRestAPIResourcesDetails.aspx?name=CRMOptionalQuotationLineID
 *
 * @property string|null $ID ID of quotation line.
 */
class OptionalQuotationLineID extends Entity
{
    public const string PATH = 'crm/OptionalQuotationLineID';

    public const array METHODS = ['POST'];

    public const ?string SCOPE = 'crm-quotes';

    public const array TYPES = [
        'ID' => 'guid',
    ];
}
