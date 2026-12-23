<?php

declare(strict_types=1);

namespace Pdik\ExactOnline\Entities\Accountancy;

use Carbon\CarbonImmutable;
use Pdik\ExactOnline\Entities\Entity;

/**
 * /api/v1/{division}/accountancy/AccountOwners (GET, POST, PUT, DELETE)
 *
 * @see https://start.exactonline.nl/docs/HlpRestAPIResourcesDetails.aspx?name=AccountancyAccountOwners
 *
 * @property string|null $ID Primary key
 * @property string|null $Account ID of the account that is owned
 * @property string|null $AccountCode Code of the account that is owned
 * @property string|null $AccountName Name of the account that is owned
 * @property CarbonImmutable|null $Created Creation date
 * @property string|null $Creator User ID of the creator
 * @property string|null $CreatorFullName Name of the creator
 * @property int|null $Division Division code
 * @property CarbonImmutable|null $Modified Last modified date
 * @property string|null $Modifier User ID of the modifier
 * @property string|null $ModifierFullName Name of the modifier
 * @property string|null $OwnerAccount ID of the account who owns specified account
 * @property string|null $OwnerAccountCode Code of the account who owns specified account
 * @property string|null $OwnerAccountName Name of the account who owns specified account
 * @property float|null $Shares Percentage of shares that is owned. 1 is 100%, 0.5 is 50%
 */
class AccountOwner extends Entity
{
    public const string PATH = 'accountancy/AccountOwners';

    public const array METHODS = ['GET', 'POST', 'PUT', 'DELETE'];

    public const ?string SCOPE = 'accountancy-practicemanagement';

    public const array TYPES = [
        'ID' => 'guid',
        'Account' => 'guid',
        'AccountCode' => 'string',
        'AccountName' => 'string',
        'Created' => 'datetime',
        'Creator' => 'guid',
        'CreatorFullName' => 'string',
        'Division' => 'int',
        'Modified' => 'datetime',
        'Modifier' => 'guid',
        'ModifierFullName' => 'string',
        'OwnerAccount' => 'guid',
        'OwnerAccountCode' => 'string',
        'OwnerAccountName' => 'string',
        'Shares' => 'float',
    ];

    public const array READ_ONLY = [
        'AccountCode',
        'AccountName',
        'Created',
        'CreatorFullName',
        'Modified',
        'Modifier',
        'ModifierFullName',
        'OwnerAccountCode',
        'OwnerAccountName',
    ];

    public const array CREATE_ONLY = [
        'ID',
    ];
}
