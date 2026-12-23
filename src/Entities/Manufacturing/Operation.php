<?php

declare(strict_types=1);

namespace Pdik\ExactOnline\Entities\Manufacturing;

use Carbon\CarbonImmutable;
use Pdik\ExactOnline\Entities\Entity;

/**
 * /api/v1/{division}/manufacturing/Operations (GET, POST, PUT, DELETE)
 *
 * @see https://start.exactonline.nl/docs/HlpRestAPIResourcesDetails.aspx?name=ManufacturingOperations
 *
 * @property string|null $ID Primary key
 * @property string|null $Code Code of the operation
 * @property CarbonImmutable|null $Created Creation date
 * @property string|null $Creator User ID of creator
 * @property string|null $CreatorFullName Name of creator
 * @property string|null $Description Description of the operation
 * @property int|null $Division Division code
 * @property int|null $HasSuppliers Indicates if the operation has suppliers associated with it
 * @property string|null $Item Reference to Items table
 * @property string|null $ItemDescription Description of Item
 * @property CarbonImmutable|null $Modified Last modified date
 * @property string|null $Modifier User ID of modifier
 * @property string|null $ModifierFullName Name of modifier
 * @property string|null $Notes Extra remarks
 * @property string|null $Searchcode Search code for the operation
 * @property int|null $Status Status of the operation
 */
class Operation extends Entity
{
    public const string PATH = 'manufacturing/Operations';

    public const array METHODS = ['GET', 'POST', 'PUT', 'DELETE'];

    public const ?string SCOPE = 'manufacturing-production';

    public const array TYPES = [
        'ID' => 'guid',
        'Code' => 'string',
        'Created' => 'datetime',
        'Creator' => 'guid',
        'CreatorFullName' => 'string',
        'Description' => 'string',
        'Division' => 'int',
        'HasSuppliers' => 'int',
        'Item' => 'guid',
        'ItemDescription' => 'string',
        'Modified' => 'datetime',
        'Modifier' => 'guid',
        'ModifierFullName' => 'string',
        'Notes' => 'string',
        'Searchcode' => 'string',
        'Status' => 'int',
    ];

    public const array REQUIRED = [
        'Code',
        'Description',
    ];

    public const array READ_ONLY = [
        'Created',
        'Creator',
        'CreatorFullName',
        'Division',
        'ItemDescription',
        'Modified',
        'Modifier',
        'ModifierFullName',
    ];

    public const array CREATE_ONLY = [
        'ID',
    ];
}
