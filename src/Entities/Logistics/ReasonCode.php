<?php

declare(strict_types=1);

namespace Pdik\ExactOnline\Entities\Logistics;

use Carbon\CarbonImmutable;
use Pdik\ExactOnline\Entities\Entity;

/**
 * /api/v1/{division}/logistics/ReasonCodes (GET)
 *
 * @see https://start.exactonline.nl/docs/HlpRestAPIResourcesDetails.aspx?name=LogisticsReasonCodes
 *
 * @property string|null $ID Primary key.
 * @property int|null $Active Indicates if the reason code is active.
 * @property string|null $Code Code of the reason.
 * @property CarbonImmutable|null $Created Creation date.
 * @property string|null $Creator User ID of creator.
 * @property string|null $CreatorFullName Name of creator.
 * @property string|null $Description Description of the reason code.
 * @property int|null $Division Division code.
 * @property CarbonImmutable|null $Modified Last modified date.
 * @property string|null $Modifier User ID of modifier.
 * @property string|null $ModifierFullName Name of modifier.
 * @property string|null $Notes Extra notes.
 * @property list<ReasonCodesLinkType>|null $Types Collection of types
 */
class ReasonCode extends Entity
{
    public const string PATH = 'logistics/ReasonCodes';

    public const array METHODS = ['GET'];

    public const ?string SCOPE = 'logistics-items';

    public const array TYPES = [
        'ID' => 'guid',
        'Active' => 'int',
        'Code' => 'string',
        'Created' => 'datetime',
        'Creator' => 'guid',
        'CreatorFullName' => 'string',
        'Description' => 'string',
        'Division' => 'int',
        'Modified' => 'datetime',
        'Modifier' => 'guid',
        'ModifierFullName' => 'string',
        'Notes' => 'string',
    ];

    public const array RELATIONS = [
        'Types' => ReasonCodesLinkType::class,
    ];
}
