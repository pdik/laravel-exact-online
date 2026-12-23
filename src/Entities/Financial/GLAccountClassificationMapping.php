<?php

declare(strict_types=1);

namespace Pdik\ExactOnline\Entities\Financial;

use Pdik\ExactOnline\Entities\Entity;

/**
 * /api/v1/{division}/financial/GLAccountClassificationMappings (GET, POST, PUT, DELETE)
 *
 * @see https://start.exactonline.nl/docs/HlpRestAPIResourcesDetails.aspx?name=FinancialGLAccountClassificationMappings
 *
 * @property string|null $ID Primary key
 * @property string|null $Classification ID of the classification
 * @property string|null $ClassificationCode Code of the classification
 * @property string|null $ClassificationDescription Description of the classification
 * @property int|null $Division Division of the classification mapping
 * @property string|null $GLAccount ID of the general ledger account
 * @property string|null $GLAccountCode Code of the general ledger account
 * @property string|null $GLAccountDescription Description of the general ledger account
 * @property string|null $GLSchemeCode Code of the general ledger scheme
 * @property string|null $GLSchemeDescription Description of the general ledger scheme
 * @property string|null $GLSchemeID General ledger scheme ID of the element
 */
class GLAccountClassificationMapping extends Entity
{
    public const string PATH = 'financial/GLAccountClassificationMappings';

    public const array METHODS = ['GET', 'POST', 'PUT', 'DELETE'];

    public const ?string SCOPE = 'financial-generalledgers';

    public const array TYPES = [
        'ID' => 'guid',
        'Classification' => 'guid',
        'ClassificationCode' => 'string',
        'ClassificationDescription' => 'string',
        'Division' => 'int',
        'GLAccount' => 'guid',
        'GLAccountCode' => 'string',
        'GLAccountDescription' => 'string',
        'GLSchemeCode' => 'string',
        'GLSchemeDescription' => 'string',
        'GLSchemeID' => 'guid',
    ];

    public const array REQUIRED = [
        'Classification',
        'GLAccount',
        'GLSchemeID',
    ];

    public const array READ_ONLY = [
        'ClassificationCode',
        'ClassificationDescription',
        'Division',
        'GLAccountCode',
        'GLAccountDescription',
        'GLSchemeCode',
        'GLSchemeDescription',
    ];

    public const array CREATE_ONLY = [
        'ID',
    ];
}
