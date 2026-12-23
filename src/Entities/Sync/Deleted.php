<?php

declare(strict_types=1);

namespace Pdik\ExactOnline\Entities\Sync;

use Carbon\CarbonImmutable;
use Pdik\ExactOnline\Entities\Entity;

/**
 * /api/v1/{division}/sync/Deleted (GET)
 *
 * @see https://start.exactonline.nl/docs/HlpRestAPIResourcesDetails.aspx?name=SyncDeleted
 *
 * @property int|null $Timestamp Timestamp
 * @property string|null $DeletedBy UserID of person who deleted record
 * @property CarbonImmutable|null $DeletedDate Deleted date
 * @property int|null $Division Division code
 * @property string|null $EntityKey Entity key
 * @property int|null $EntityType Entity Types: 1= TransactionLines 2= Accounts 3= Addresses 4= Attachments 5= Contacts 6= Documents 7= GLAccounts 8= ItemPrices 9= Items 10=...
 * @property string|null $ID Primary key
 */
class Deleted extends Entity
{
    public const string PATH = 'sync/Deleted';

    public const array METHODS = ['GET'];

    public const array KEY = ['Timestamp'];

    public const ?string SCOPE = 'organization-administration';

    public const array TYPES = [
        'Timestamp' => 'int64',
        'DeletedBy' => 'guid',
        'DeletedDate' => 'datetime',
        'Division' => 'int',
        'EntityKey' => 'guid',
        'EntityType' => 'int',
        'ID' => 'guid',
    ];
}
