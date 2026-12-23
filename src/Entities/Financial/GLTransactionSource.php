<?php

declare(strict_types=1);

namespace Pdik\ExactOnline\Entities\Financial;

use Pdik\ExactOnline\Entities\Entity;

/**
 * /api/v1/{division}/financial/GLTransactionSources (GET)
 *
 * @see https://start.exactonline.nl/docs/HlpRestAPIResourcesDetails.aspx?name=FinancialGLTransactionSources
 *
 * @property int|null $ID
 * @property string|null $Description Find more information here
 * @property string|null $DescriptionSuffix Find more information here
 */
class GLTransactionSource extends Entity
{
    public const string PATH = 'financial/GLTransactionSources';

    public const array METHODS = ['GET'];

    public const ?string SCOPE = 'financial-generalledgers';

    public const array TYPES = [
        'ID' => 'int',
        'Description' => 'string',
        'DescriptionSuffix' => 'string',
    ];
}
