<?php

declare(strict_types=1);

namespace Pdik\ExactOnline\Entities\Financial;

use Pdik\ExactOnline\Entities\Entity;

/**
 * /api/v1/{division}/financial/GLTransactionTypes (GET)
 *
 * @see https://start.exactonline.nl/docs/HlpRestAPIResourcesDetails.aspx?name=FinancialGLTransactionTypes
 *
 * @property int|null $ID
 * @property string|null $Description Find more information here
 * @property string|null $DescriptionSuffix Find more information here
 */
class GLTransactionType extends Entity
{
    public const string PATH = 'financial/GLTransactionTypes';

    public const array METHODS = ['GET'];

    public const ?string SCOPE = 'financial-generalledgers';

    public const array TYPES = [
        'ID' => 'int',
        'Description' => 'string',
        'DescriptionSuffix' => 'string',
    ];
}
