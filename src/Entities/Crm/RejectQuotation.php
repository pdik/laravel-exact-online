<?php

declare(strict_types=1);

namespace Pdik\ExactOnline\Entities\Crm;

use Pdik\ExactOnline\Entities\Entity;

/**
 * /api/v1/{division}/crm/RejectQuotation (POST)
 *
 * @see https://start.exactonline.nl/docs/HlpRestAPIResourcesDetails.aspx?name=CRMRejectQuotation
 *
 * @property string|null $QuotationID Identifier of the quotation.
 * @property int|null $Division Division code.
 * @property string|null $ErrorMessage Contains the error message if an error occurred during the rejection of the quotation.
 * @property string|null $NotificationLayout Based on this layout the notification email is sent. In case it is not specified, then no email is sent.
 * @property string|null $OpportunityStage The stage of the linked opportunity after rejecting the quotation.
 * @property string|null $ReasonCode Reason why the quotation was rejected.
 * @property string|null $SuccessMessage Contains information if the quotation was successfully rejected.
 */
class RejectQuotation extends Entity
{
    public const string PATH = 'crm/RejectQuotation';

    public const array METHODS = ['POST'];

    public const array KEY = ['QuotationID'];

    public const ?string SCOPE = 'crm-quotes';

    public const array TYPES = [
        'QuotationID' => 'guid',
        'Division' => 'int',
        'ErrorMessage' => 'string',
        'NotificationLayout' => 'guid',
        'OpportunityStage' => 'guid',
        'ReasonCode' => 'guid',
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
