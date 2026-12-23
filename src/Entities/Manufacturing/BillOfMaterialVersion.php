<?php

declare(strict_types=1);

namespace Pdik\ExactOnline\Entities\Manufacturing;

use Carbon\CarbonImmutable;
use Pdik\ExactOnline\Entities\Entity;

/**
 * /api/v1/{division}/manufacturing/BillOfMaterialVersions (GET, POST, PUT, DELETE)
 *
 * @see https://start.exactonline.nl/docs/HlpRestAPIResourcesDetails.aspx?name=ManufacturingBillOfMaterialVersions
 *
 * @property string|null $ID Primary key
 * @property float|null $BatchQuantity Batch Quantity of Item Version
 * @property string|null $CadDrawingUrl Cad drawing URL
 * @property float|null $CalculatedCostPrice Calculated Cost Price of Item Version
 * @property CarbonImmutable|null $Created Creation date
 * @property string|null $Creator User ID of creator
 * @property string|null $CreatorFullName Name of creator
 * @property string|null $Description Description of the item version
 * @property int|null $Division Division code
 * @property int|null $IsDefault Indicates if this is the default item version that will be assigned when a item is selected
 * @property string|null $Item Reference to Items table
 * @property string|null $ItemDescription Description of Item
 * @property CarbonImmutable|null $Modified Last modified date
 * @property string|null $Modifier User ID of modifier
 * @property string|null $ModifierFullName Name of modifier
 * @property string|null $Notes Line notes
 * @property int|null $OrderLeadDays Order lead days for item
 * @property int|null $ProductionLeadDays Production lead time in days of Item version
 * @property int|null $Status Statuses of Item version: 10-Engineering change pending, 20-Engineering change approved, 30-Active & 40-Historic
 * @property string|null $StatusDescription Description of Status
 * @property int|null $Type Type of Item version: 10-Sales bill of material, 20-Manufacturing recipe
 * @property string|null $TypeDescription Description of Type
 * @property CarbonImmutable|null $VersionDate Version date
 * @property int|null $VersionNumber Version Number
 */
class BillOfMaterialVersion extends Entity
{
    public const string PATH = 'manufacturing/BillOfMaterialVersions';

    public const array METHODS = ['GET', 'POST', 'PUT', 'DELETE'];

    public const ?string SCOPE = 'manufacturing-production';

    public const array TYPES = [
        'ID' => 'guid',
        'BatchQuantity' => 'float',
        'CadDrawingUrl' => 'string',
        'CalculatedCostPrice' => 'float',
        'Created' => 'datetime',
        'Creator' => 'guid',
        'CreatorFullName' => 'string',
        'Description' => 'string',
        'Division' => 'int',
        'IsDefault' => 'int',
        'Item' => 'guid',
        'ItemDescription' => 'string',
        'Modified' => 'datetime',
        'Modifier' => 'guid',
        'ModifierFullName' => 'string',
        'Notes' => 'string',
        'OrderLeadDays' => 'int',
        'ProductionLeadDays' => 'int',
        'Status' => 'int',
        'StatusDescription' => 'string',
        'Type' => 'int',
        'TypeDescription' => 'string',
        'VersionDate' => 'datetime',
        'VersionNumber' => 'int',
    ];

    public const array REQUIRED = [
        'Description',
        'Item',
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
        'StatusDescription',
        'TypeDescription',
        'VersionNumber',
    ];

    public const array CREATE_ONLY = [
        'ID',
    ];
}
