<?php

declare(strict_types=1);

namespace Pdik\ExactOnline\Entities\Crm;

use Carbon\CarbonImmutable;
use Pdik\ExactOnline\Entities\Entity;

/**
 * /api/v1/{division}/crm/AccountClassifications (GET)
 *
 * @see https://start.exactonline.nl/docs/HlpRestAPIResourcesDetails.aspx?name=CRMAccountClassifications
 *
 * @property string|null $ID Primary key
 * @property string|null $AccountClassificationName Reference to Account classification name
 * @property string|null $AccountClassificationNameDescription Description of AccountClassificationName
 * @property string|null $Code Account classification code
 * @property CarbonImmutable|null $Created Creation date
 * @property string|null $Creator User ID of creator
 * @property string|null $CreatorFullName Name of creator
 * @property string|null $Description Description
 * @property int|null $Division Division code
 * @property CarbonImmutable|null $Modified Last modified date
 * @property string|null $Modifier User ID of modifier
 * @property string|null $ModifierFullName Name of modifier
 */
class AccountClassification extends Entity
{
    public const string PATH = 'crm/AccountClassifications';

    public const array METHODS = ['GET'];

    public const ?string SCOPE = 'crm-accounts';

    public const array TYPES = [
        'ID' => 'guid',
        'AccountClassificationName' => 'guid',
        'AccountClassificationNameDescription' => 'string',
        'Code' => 'string',
        'Created' => 'datetime',
        'Creator' => 'guid',
        'CreatorFullName' => 'string',
        'Description' => 'string',
        'Division' => 'int',
        'Modified' => 'datetime',
        'Modifier' => 'guid',
        'ModifierFullName' => 'string',
    ];
}
