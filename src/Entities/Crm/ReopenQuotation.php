<?php

declare(strict_types=1);

namespace Pdik\ExactOnline\Entities\Crm;

use Pdik\ExactOnline\Entities\Entity;

/**
 * /api/v1/{division}/crm/ReopenQuotation (POST)
 *
 * @see https://start.exactonline.nl/docs/HlpRestAPIResourcesDetails.aspx?name=CRMReopenQuotation
 *
 * @property string|null $QuotationID Identifier of the quotation.
 * @property int|null $Division Division code.
 * @property string|null $ErrorMessage Contains the error message if an error occurred during the reopening of the quotation.
 * @property string|null $SuccessMessage Contains information if the quotation was successfully reopened.
 */
class ReopenQuotation extends Entity
{
    public const string PATH = 'crm/ReopenQuotation';

    public const array METHODS = ['POST'];

    public const array KEY = ['QuotationID'];

    public const ?string SCOPE = 'crm-quotes';

    public const array TYPES = [
        'QuotationID' => 'guid',
        'Division' => 'int',
        'ErrorMessage' => 'string',
        'SuccessMessage' => 'string',
    ];

    public const array REQUIRED = [
        'QuotationID',
    ];

    public const array READ_ONLY = [
        'Division',
        'ErrorMessage',
        'SuccessMessage',
    ];
}
