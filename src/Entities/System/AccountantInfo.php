<?php

declare(strict_types=1);

namespace Pdik\ExactOnline\Entities\System;

use Pdik\ExactOnline\Entities\Entity;

/**
 * /api/v1/{division}/system/AccountantInfo (GET)
 *
 * @see https://start.exactonline.nl/docs/HlpRestAPIResourcesDetails.aspx?name=SystemSystemAccountantInfo
 *
 * @property string|null $ID The account ID of the accountant.
 * @property string|null $AddressLine1 First address line.
 * @property string|null $AddressLine2 Second address line.
 * @property string|null $AddressLine3 Third address line.
 * @property string|null $City City.
 * @property string|null $Email Email.
 * @property bool|null $IsAccountant Indicates if the customer is an accountant himself.
 * @property string|null $Logo Logo.
 * @property string|null $MenuLogoUrl Url to retrieve the logo of the accountant.
 * @property string|null $Name The name of the accountant.
 * @property string|null $Phone Phone.
 * @property string|null $Postcode Postcode.
 * @property string|null $Website Website.
 */
class AccountantInfo extends Entity
{
    public const string PATH = 'system/AccountantInfo';

    public const array METHODS = ['GET'];

    public const ?string SCOPE = 'organization-administration';

    public const array TYPES = [
        'ID' => 'guid',
        'AddressLine1' => 'string',
        'AddressLine2' => 'string',
        'AddressLine3' => 'string',
        'City' => 'string',
        'Email' => 'string',
        'IsAccountant' => 'bool',
        'Logo' => 'binary',
        'MenuLogoUrl' => 'string',
        'Name' => 'string',
        'Phone' => 'string',
        'Postcode' => 'string',
        'Website' => 'string',
    ];
}
