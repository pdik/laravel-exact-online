<?php

declare(strict_types=1);

namespace Pdik\ExactOnline\Entities\Inventory;

use Carbon\CarbonImmutable;
use Pdik\ExactOnline\Entities\Entity;

/**
 * /api/v1/{division}/inventory/AssemblyBillOfMaterialMaterials (GET, POST, PUT, DELETE)
 *
 * @see https://start.exactonline.nl/docs/HlpRestAPIResourcesDetails.aspx?name=InventoryAssemblyBillOfMaterialMaterials
 *
 * @property string|null $ID Primary key
 * @property string|null $AssembledItem Main item
 * @property string|null $AssembledItemCode Main item code
 * @property string|null $AssembledItemDescription Main item description
 * @property int|null $AssembledLeadDays Main item assembly lead days
 * @property float|null $BatchQuantity Main item batch quantity
 * @property CarbonImmutable|null $Created Creation date
 * @property string|null $Creator User ID of the creator
 * @property int|null $Division Division
 * @property int|null $LineNumber Line number
 * @property CarbonImmutable|null $Modified Last modified date
 * @property string|null $Modifier User ID of the modifier
 * @property string|null $PartItem Key of part item
 * @property string|null $PartItemCode Part item code
 * @property string|null $PartItemDescription Part item description
 * @property float|null $Quantity Quantity of the part item to produce main item
 * @property float|null $QuantityBatch Quantity of the part item to produce the batch
 * @property bool|null $UpdateCostPrice Indicates if cost price is updated
 * @property int|null $UseExplosion Indicates if main item assemble at delivery is used
 */
class AssemblyBillOfMaterialMaterial extends Entity
{
    public const string PATH = 'inventory/AssemblyBillOfMaterialMaterials';

    public const array METHODS = ['GET', 'POST', 'PUT', 'DELETE'];

    public const ?string SCOPE = 'manufacturing-production';

    public const array TYPES = [
        'ID' => 'guid',
        'AssembledItem' => 'guid',
        'AssembledItemCode' => 'string',
        'AssembledItemDescription' => 'string',
        'AssembledLeadDays' => 'int',
        'BatchQuantity' => 'float',
        'Created' => 'datetime',
        'Creator' => 'guid',
        'Division' => 'int',
        'LineNumber' => 'int',
        'Modified' => 'datetime',
        'Modifier' => 'guid',
        'PartItem' => 'guid',
        'PartItemCode' => 'string',
        'PartItemDescription' => 'string',
        'Quantity' => 'float',
        'QuantityBatch' => 'float',
        'UpdateCostPrice' => 'bool',
        'UseExplosion' => 'int',
    ];

    public const array REQUIRED = [
        'AssembledItem',
        'PartItem',
    ];

    public const array READ_ONLY = [
        'AssembledItemCode',
        'AssembledItemDescription',
        'AssembledLeadDays',
        'BatchQuantity',
        'Created',
        'Creator',
        'Division',
        'LineNumber',
        'Modified',
        'Modifier',
        'PartItemCode',
        'PartItemDescription',
        'QuantityBatch',
        'UseExplosion',
    ];

    public const array CREATE_ONLY = [
        'ID',
    ];
}
