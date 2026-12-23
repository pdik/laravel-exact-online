<?php

declare(strict_types=1);

namespace Pdik\ExactOnline\Entities\Crm;

use Pdik\ExactOnline\Entities\Entity;

/**
 * /api/v1/{division}/crm/AddressStates (GET)
 *
 * @see https://start.exactonline.nl/docs/HlpRestAPIResourcesDetails.aspx?name=CRMAddressStates
 *
 * @property string|null $ID Primary key
 * @property string|null $Country Country code
 * @property string|null $DisplayValue Description of state prefixed with the code
 * @property float|null $Latitude Latitude
 * @property float|null $Longitude Longitude
 * @property string|null $Name State name
 * @property string|null $State State code
 */
class AddressState extends Entity
{
    public const string PATH = 'crm/AddressStates';

    public const array METHODS = ['GET'];

    public const ?string SCOPE = 'crm-accounts';

    public const array TYPES = [
        'ID' => 'guid',
        'Country' => 'string',
        'DisplayValue' => 'string',
        'Latitude' => 'float',
        'Longitude' => 'float',
        'Name' => 'string',
        'State' => 'string',
    ];
}
