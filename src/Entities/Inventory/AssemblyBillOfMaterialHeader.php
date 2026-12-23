<?php

declare(strict_types=1);

namespace Pdik\ExactOnline\Entities\Inventory;

use Carbon\CarbonImmutable;
use Pdik\ExactOnline\Entities\Entity;

/**
 * /api/v1/{division}/inventory/AssemblyBillOfMaterialHeader (GET, POST, PUT, DELETE)
 *
 * @see https://start.exactonline.nl/docs/HlpRestAPIResourcesDetails.aspx?name=InventoryAssemblyBillOfMaterialHeader
 *
 * @property string|null $ID Primary key, it is an item ID
 * @property int|null $AssembledLeadDays Main item assembly lead days
 * @property list<AssemblyBillOfMaterialMaterial>|null $AssemblyBillOfMaterialMaterials Collection of materials
 * @property float|null $BatchQuantity Quantity of the material needed to produce the batch
 * @property string|null $Code Item code
 * @property float|null $CostPrice Cost price of the item
 * @property CarbonImmutable|null $Created Creation date
 * @property string|null $Creator User ID of creator
 * @property string|null $CreatorFullName Name of creator
 * @property string|null $Description Description of the item
 * @property int|null $Division Division
 * @property CarbonImmutable|null $Modified Last modified date
 * @property string|null $Modifier User ID of modifier
 * @property string|null $ModifierFullName Name of modifier
 * @property string|null $Notes Notes
 * @property bool|null $UpdateCostPrice Indicates if cost price is updated
 * @property int|null $UseExplosion Indicates if main item assemble at delivery is used
 */
class AssemblyBillOfMaterialHeader extends Entity
{
    public const string PATH = 'inventory/AssemblyBillOfMaterialHeader';

    public const array METHODS = ['GET', 'POST', 'PUT', 'DELETE'];

    public const ?string SCOPE = 'manufacturing-production';

    public const array TYPES = [
        'ID' => 'guid',
        'AssembledLeadDays' => 'int',
        'BatchQuantity' => 'float',
        'Code' => 'string',
        'CostPrice' => 'float',
        'Created' => 'datetime',
        'Creator' => 'guid',
        'CreatorFullName' => 'string',
        'Description' => 'string',
        'Division' => 'int',
        'Modified' => 'datetime',
        'Modifier' => 'guid',
        'ModifierFullName' => 'string',
        'Notes' => 'string',
        'UpdateCostPrice' => 'bool',
        'UseExplosion' => 'int',
    ];

    public const array RELATIONS = [
        'AssemblyBillOfMaterialMaterials' => AssemblyBillOfMaterialMaterial::class,
    ];

    public const array REQUIRED = [
        'AssemblyBillOfMaterialMaterials',
    ];

    public const array READ_ONLY = [
        'Code',
        'CostPrice',
        'Created',
        'Creator',
        'CreatorFullName',
        'Description',
        'Division',
        'Modified',
        'Modifier',
        'ModifierFullName',
        'Notes',
    ];

    public const array CREATE_ONLY = [
        'ID',
        'AssemblyBillOfMaterialMaterials',
    ];
}
