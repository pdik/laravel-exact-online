<?php

declare(strict_types=1);

namespace Pdik\ExactOnline\Entities\Read;

use Pdik\ExactOnline\Entities\Entity;

/**
 * /api/v1/{division}/read/project/HourTypesByProjectAndDate (GET)
 *
 * @see https://start.exactonline.nl/docs/HlpRestAPIResourcesDetails.aspx?name=ReadProjectHourTypesByProjectAndDate
 *
 * @property string|null $ItemId GUID id of the item that is linked to the project
 * @property string|null $ItemCode Code of the item that is linked to the project
 * @property string|null $ItemDescription Description of the item that is linked to the project
 */
class ProjectHourTypesByProjectAndDate extends Entity
{
    public const string PATH = 'read/project/HourTypesByProjectAndDate';

    public const array METHODS = ['GET'];

    public const array KEY = ['ItemId'];

    public const ?string SCOPE = 'projects-billing';

    public const array TYPES = [
        'ItemId' => 'guid',
        'ItemCode' => 'string',
        'ItemDescription' => 'string',
    ];
}
