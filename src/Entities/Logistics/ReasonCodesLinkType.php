<?php

declare(strict_types=1);

namespace Pdik\ExactOnline\Entities\Logistics;

use Pdik\ExactOnline\Entities\Entity;

/**
 * /api/v1/{division}/logistics/ReasonCodesLinkTypes (GET)
 *
 * @see https://start.exactonline.nl/docs/HlpRestAPIResourcesDetails.aspx?name=LogisticsReasonCodesLinkTypes
 *
 * @property string|null $ID Primary key
 * @property string|null $Reason The reason linked to the type
 * @property int|null $Type Type of the reason code.
 * @property string|null $TypeDescription Description of the type of the reason code.
 */
class ReasonCodesLinkType extends Entity
{
    public const string PATH = 'logistics/ReasonCodesLinkTypes';

    public const array METHODS = ['GET'];

    public const ?string SCOPE = 'logistics-items';

    public const array TYPES = [
        'ID' => 'guid',
        'Reason' => 'guid',
        'Type' => 'int',
        'TypeDescription' => 'string',
    ];
}
