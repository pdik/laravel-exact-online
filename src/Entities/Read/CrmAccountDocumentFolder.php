<?php

declare(strict_types=1);

namespace Pdik\ExactOnline\Entities\Read;

use Carbon\CarbonImmutable;
use Pdik\ExactOnline\Entities\Entity;

/**
 * /api/v1/{division}/read/crm/AccountDocumentFolders (GET)
 *
 * @see https://start.exactonline.nl/docs/HlpRestAPIResourcesDetails.aspx?name=ReadCRMAccountDocumentFolders
 *
 * @property string|null $ID Primary key
 * @property string|null $Code Document folder code
 * @property int|null $CountOfDocuments Count of documents for current account in current folder
 * @property CarbonImmutable|null $Created Creation date
 * @property string|null $Creator User ID of creator
 * @property string|null $CreatorFullName Name of creator
 * @property string|null $Description Document folder description
 * @property int|null $Division Division code
 * @property bool|null $IsRootConV2 IsRootConV2
 * @property CarbonImmutable|null $Modified Last modified date
 * @property string|null $Modifier User ID of modifier
 * @property string|null $ModifierFullName Name of modifier
 * @property string|null $ParentFolder Document folder parent folder ID
 * @property int|null $Share Share status of this folder
 * @property int|null $SharePointConnectionStatus SharePointConnectionStatus of this folder
 * @property string|null $SharePointID SharePointID of this folder
 */
class CrmAccountDocumentFolder extends Entity
{
    public const string PATH = 'read/crm/AccountDocumentFolders';

    public const array METHODS = ['GET'];

    public const ?string SCOPE = 'organization-documents';

    public const array TYPES = [
        'ID' => 'guid',
        'Code' => 'string',
        'CountOfDocuments' => 'int',
        'Created' => 'datetime',
        'Creator' => 'guid',
        'CreatorFullName' => 'string',
        'Description' => 'string',
        'Division' => 'int',
        'IsRootConV2' => 'bool',
        'Modified' => 'datetime',
        'Modifier' => 'guid',
        'ModifierFullName' => 'string',
        'ParentFolder' => 'guid',
        'Share' => 'int',
        'SharePointConnectionStatus' => 'int',
        'SharePointID' => 'string',
    ];
}
