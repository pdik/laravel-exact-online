<?php

declare(strict_types=1);

namespace Pdik\ExactOnline\Entities\Assets;

use Carbon\CarbonImmutable;
use Pdik\ExactOnline\Entities\Entity;

/**
 * /api/v1/{division}/assets/AssetGroups (GET)
 *
 * @see https://start.exactonline.nl/docs/HlpRestAPIResourcesDetails.aspx?name=AssetsAssetGroups
 *
 * @property string|null $ID Primary key
 * @property string|null $Code Code of the asset group
 * @property CarbonImmutable|null $Created Creation date
 * @property string|null $Creator User ID of creator
 * @property string|null $CreatorFullName Name of creator
 * @property string|null $DepreciationMethod Default depreciation method of the assets in this asset group
 * @property string|null $DepreciationMethodCode Code of the depreciation method
 * @property string|null $DepreciationMethodDescription Description of the depreciation method
 * @property string|null $Description Description of the asset group
 * @property int|null $Division Division code
 * @property string|null $GLAccountAssets GLAccount for the assets
 * @property string|null $GLAccountAssetsCode Code of the GLAccount for the assets
 * @property string|null $GLAccountAssetsDescription Description of the GLAccount for the assets
 * @property string|null $GLAccountDepreciationBS GLAccount for depreciation (Balance sheet)
 * @property string|null $GLAccountDepreciationBSCode Code of the GLAccount for depreciation (Balance sheet)
 * @property string|null $GLAccountDepreciationBSDescription Description of the GLAccount for depreciation (Balance sheet)
 * @property string|null $GLAccountDepreciationPL GLAccount for depreciation (Profit & Loss)
 * @property string|null $GLAccountDepreciationPLCode Code of the GLAccount for depreciation (Profit & Loss)
 * @property string|null $GLAccountDepreciationPLDescription Description of the GLAccount for depreciation (Profit & Loss)
 * @property string|null $GLAccountRevaluationBS GLAccount for revaluation (Balance sheet)
 * @property string|null $GLAccountRevaluationBSCode Code of the GLAccount for revaluation (Balance sheet)
 * @property string|null $GLAccountRevaluationBSDescription Description of the GLAccount for revaluation (Balance sheet)
 * @property CarbonImmutable|null $Modified Last modified date
 * @property string|null $Modifier User ID of modifier
 * @property string|null $ModifierFullName Name of modifier
 * @property string|null $Notes Notes
 */
class AssetGroup extends Entity
{
    public const string PATH = 'assets/AssetGroups';

    public const array METHODS = ['GET'];

    public const ?string SCOPE = 'financial-assets';

    public const array TYPES = [
        'ID' => 'guid',
        'Code' => 'string',
        'Created' => 'datetime',
        'Creator' => 'guid',
        'CreatorFullName' => 'string',
        'DepreciationMethod' => 'guid',
        'DepreciationMethodCode' => 'string',
        'DepreciationMethodDescription' => 'string',
        'Description' => 'string',
        'Division' => 'int',
        'GLAccountAssets' => 'guid',
        'GLAccountAssetsCode' => 'string',
        'GLAccountAssetsDescription' => 'string',
        'GLAccountDepreciationBS' => 'guid',
        'GLAccountDepreciationBSCode' => 'string',
        'GLAccountDepreciationBSDescription' => 'string',
        'GLAccountDepreciationPL' => 'guid',
        'GLAccountDepreciationPLCode' => 'string',
        'GLAccountDepreciationPLDescription' => 'string',
        'GLAccountRevaluationBS' => 'guid',
        'GLAccountRevaluationBSCode' => 'string',
        'GLAccountRevaluationBSDescription' => 'string',
        'Modified' => 'datetime',
        'Modifier' => 'guid',
        'ModifierFullName' => 'string',
        'Notes' => 'string',
    ];
}
