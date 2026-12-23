<?php

declare(strict_types=1);

namespace Pdik\ExactOnline\Entities\Accountancy;

use Carbon\CarbonImmutable;
use Pdik\ExactOnline\Entities\Entity;

/**
 * /api/v1/{division}/accountancy/AccountInvolvedAccounts (GET, POST, PUT, DELETE)
 *
 * @see https://start.exactonline.nl/docs/HlpRestAPIResourcesDetails.aspx?name=AccountancyAccountInvolvedAccounts
 *
 * @property string|null $ID Primary key
 * @property string|null $Account ID of account
 * @property string|null $AccountName Name of account
 * @property CarbonImmutable|null $Created Creation date
 * @property string|null $Creator User ID of creator
 * @property string|null $CreatorFullName Name of creator
 * @property int|null $Division Division code
 * @property string|null $InvolvedAccount ID of involved account
 * @property string|null $InvolvedAccountRelationTypeDescription Description of relation type
 * @property int|null $InvolvedAccountRelationTypeDescriptionTermId TermId of description of relation type
 * @property int|null $InvolvedAccountRelationTypeId ID of relation type
 * @property CarbonImmutable|null $Modified Last modified date
 * @property string|null $Modifier User ID of modifier
 * @property string|null $ModifierFullName Name of modifier
 * @property string|null $Notes Use to record details of important information
 */
class AccountInvolvedAccount extends Entity
{
    public const string PATH = 'accountancy/AccountInvolvedAccounts';

    public const array METHODS = ['GET', 'POST', 'PUT', 'DELETE'];

    public const ?string SCOPE = 'accountancy-practicemanagement';

    public const array TYPES = [
        'ID' => 'guid',
        'Account' => 'guid',
        'AccountName' => 'string',
        'Created' => 'datetime',
        'Creator' => 'guid',
        'CreatorFullName' => 'string',
        'Division' => 'int',
        'InvolvedAccount' => 'guid',
        'InvolvedAccountRelationTypeDescription' => 'string',
        'InvolvedAccountRelationTypeDescriptionTermId' => 'int',
        'InvolvedAccountRelationTypeId' => 'int',
        'Modified' => 'datetime',
        'Modifier' => 'guid',
        'ModifierFullName' => 'string',
        'Notes' => 'string',
    ];

    public const array CREATE_ONLY = [
        'ID',
    ];
}
